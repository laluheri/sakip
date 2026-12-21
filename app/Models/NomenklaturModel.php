<?php
namespace App\Models;

use CodeIgniter\Model;
use DomainException;

class NomenklaturModel extends Model
{
    public const TYPES = [
        'PR' => ['Program', 'bidang', 'Bidang Urusan', 'program'],
        'KG' => ['Kegiatan', 'PR', 'Program', 'kegiatan'],
        'SK' => ['Sub Kegiatan', 'KG', 'Kegiatan', 'sub'],
    ];
    protected $table = 'm_kode_unsur';
    protected $primaryKey = 'kode_unsur';
    protected $useAutoIncrement = false;

    public function listing(string $tag, string $q, int $page): array
    {
        $builder = $this->db->table('m_kode_unsur m')
            ->join('m_kode_unsur p','p.kode_unsur=m.id_parent','left')->where('m.tag',$tag);
        if ($q !== '') {
            $builder->groupStart()->like('m.kode_unsur',$q)->orLike('m.unsur',$q)
                ->orLike('p.unsur',$q)->groupEnd();
        }
        $total = $builder->countAllResults(false);
        $pages = max(1,(int) ceil($total/25));
        $page = min($pages,max(1,$page));
        $rows = $builder->select('m.kode_unsur,m.unsur,m.id_parent,m.is_aktif,p.unsur AS induk')
            ->orderBy('m.kode_unsur')->get(25,($page-1)*25)->getResult();
        return compact('total','pages','page','rows');
    }

    public function parents(string $tag): array
    {
        $parents = $this->db->table($this->table)->select('kode_unsur,unsur')
            ->where(['tag'=>self::TYPES[$tag][1],'is_aktif'=>1])->orderBy('kode_unsur')->get()->getResult();
        // Kode nonaktif tetap terdaftar dan tidak boleh ditawarkan kembali.
        $children = $this->db->table($this->table)->select('id_parent,kode_unsur')
            ->where('tag',$tag)->get()->getResult();
        $groups = [];
        foreach ($children as $row) {
            $groups[$row->id_parent][] = $row->kode_unsur;
        }
        foreach ($parents as $parent) {
            $parent->usedCodes = $groups[$parent->kode_unsur] ?? [];
            $parent->suggestions = self::suggestCodes($tag, $parent->kode_unsur, $groups[$parent->kode_unsur] ?? []);
        }
        return $parents;
    }

    public static function suggestCodes(string $tag, string $parent, array $codes): array
    {
        $prefix = $parent.'.';
        $width = 1;
        $limit = 99999;
        if ($tag === 'KG') {
            // Pertahankan kelompok kegiatan terakhir, misalnya 2.01 sampai 2.99.
            $group = null;
            foreach ($codes as $code) {
                if (preg_match('/\.([0-9])\.[0-9]{2}$/D', $code, $matches)) {
                    $group = max($group ?? 0, (int)$matches[1]);
                }
            }
            $prefix .= ($group ?? 2).'.';
            $width = 2;
            $limit = 99;
        }
        $used = [];
        foreach ($codes as $code) {
            if (!str_starts_with($code, $prefix)) continue;
            $part = substr($code, strlen($prefix));
            if (!ctype_digit($part)) continue;
            $used[(int)$part] = $code;
            $width = max($width, strlen($part));
        }
        $last = $used ? max(array_keys($used)) : 0;
        $format = static fn($n) => $prefix.str_pad((string)$n, $width, '0', STR_PAD_LEFT);
        $gap = 1;
        while (isset($used[$gap])) $gap++;
        return [
            'last' => $last ? $used[$last] : '',
            'next' => $last < $limit ? $format($last+1) : '',
            'gap' => $gap < $last ? $format($gap) : '',
        ];
    }

    public function item(string $tag, string $code)
    {
        return $this->db->table($this->table)->where(['tag'=>$tag,'kode_unsur'=>$code])->get()->getRow();
    }

    public function saveItem(array $fields): string
    {
        return $this->saveBatch([$fields])[0];
    }

    public function saveBatch(array $items): array
    {
        if (!$items) throw new DomainException('Tambahkan minimal satu baris.');
        if (!$this->db->transBegin()) throw new \RuntimeException('Transaksi tidak tersedia.');
        $codes = [];
        try {
            foreach ($items as $fields) {
                try {
                    $codes[] = $this->persistItem($fields);
                } catch (DomainException $error) {
                    throw new DomainException('Baris '.(count($codes)+1).' - '.$error->getMessage());
                }
            }
            if (!$this->db->transStatus() || !$this->db->transCommit()) throw new \RuntimeException('Transaksi gagal.');
            return $codes;
        } catch (\Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    private function persistItem(array $fields): string
    {
        $tag = $fields['tag'] ?? '';
        $name = trim($fields['name'] ?? '');
        $code = $fields['code'] ?? '';
        $status = $fields['active'] ?? '';
        if (!isset(self::TYPES[$tag]) || !in_array($status,['0','1'],true) || $name === '' ||
            strlen($name)>65535 || strip_tags($name)!==$name) {
            throw new DomainException('Isi nama berupa teks biasa dan pilih status.');
        }
        $values = ['unsur'=>$name,'is_aktif'=>(int)$status];
        $current = $code === '' ? null : $this->locked($code);
        if ($code !== '' && (!$current || $current->tag !== $tag)) {
            throw new DomainException('Kode tidak ditemukan pada kategori ini.');
        }
        $parent = $this->locked($current->id_parent ?? $fields['parent'] ?? '');
        if (!$parent || $parent->tag !== self::TYPES[$tag][1] || (!$parent->is_aktif && (!$current || $status==='1'))) {
            throw new DomainException('Pilih induk aktif sesuai kategori.');
        }
        if ($current) {
            if ($current->is_aktif && $status === '0') {
                if ($this->db->table($this->table)->where(['id_parent'=>$code,'is_aktif'=>1])->countAllResults()) {
                    throw new DomainException('Masih ada turunan aktif. Nonaktifkan turunan terlebih dahulu.');
                }
                if ($this->db->table('renstra_detail')->where(['kode_unsur'=>$code,'is_aktif'=>1])->countAllResults()) {
                    throw new DomainException('Kode masih digunakan dalam Renstra aktif.');
                }
            }
            $ok = $this->db->table($this->table)->where('kode_unsur',$code)->update($values);
        } else {
            $code = $fields['kode_unsur'] ?? '';
            $prefix = $parent->kode_unsur.'.';
            if (!is_string($code) || !str_starts_with($code, $prefix)) {
                throw new DomainException('Kode unsur lengkap harus diawali dengan '.$prefix);
            }
            // Pisahkan komponen untuk kolom hierarki tanpa mengubah kode lengkap.
            $suffix = substr($code, strlen($prefix));
            $pattern = $tag === 'KG' ? '/^[0-9]\.[0-9]{2}$/D' : '/^[0-9]{1,5}$/D';
            if (!preg_match($pattern,$suffix)) throw new DomainException('Format kode unsur tidak sesuai contoh.');
            if (strlen($code)>36 || $this->locked($code)) throw new DomainException('Kode terlalu panjang atau sudah terdaftar.');
            $values += ['kode_unsur'=>$code,'tag'=>$tag,'id_parent'=>$parent->kode_unsur];
            foreach (['urusan','bidang','program','kegiatan','sub'] as $column) {
                $values[$column] = $parent->$column;
            }
            $values[self::TYPES[$tag][3]] = $suffix;
            $ok = $this->db->table($this->table)->insert($values);
        }
        if (!$ok) throw new \RuntimeException('Transaksi gagal.');
        return $code;
    }

    private function locked(string $code)
    {
        return $this->db->query('SELECT * FROM m_kode_unsur WHERE kode_unsur = ? FOR UPDATE',[$code])->getRow();
    }
}
