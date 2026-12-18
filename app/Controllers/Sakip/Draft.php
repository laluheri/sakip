<?php

namespace App\Controllers\Sakip;

use App\Controllers\BaseController;
use App\Models\MasterModel;
use App\Models\RenstraModel;
use App\Models\RenstraDraftModel;


class Draft extends BaseController {

    private $renstra_aktif;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->curl = \Config\Services::curlrequest();
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            header('Location: ' . base_url('auth'));
            exit();
        }

        $this->renstramodel = new RenstraModel();
        $this->mastermodel = new MasterModel();

        $this->success = array('message' => 'Proses simpan berhasil', 'type' => 'success', 'status' => 'ok');
        $this->delete = array('message' => 'Hapus data berhasil', 'type' => 'success', 'status' => 'ok');
        $this->failed = array('message' => 'Proses simpan gagal', 'type' => 'error', 'status' => false);

        $this->renstra_aktif = $this->renstramodel->getRenstra(array("is_aktif_renstra" => '1', "kategori" => VISI));
        if (empty($this->renstra_aktif)) {
            return redirect()->to(site_url('renstra/visi'));
        } else {
            $this->renstra_aktif = $this->renstra_aktif[0];
        }
    }

    public function index(){
        $data['id_unit'] = $_SESSION['user']->id_unit;

        if(\App\Filters\AksesInspektorat::canReadAll()) $data["unit"] = $this->renstramodel->findUnit("");
        else $data["unit"] = $this->renstramodel->findUnit($data);

        $data["daerah"] = $this->renstramodel->getDaerah();
        $data['id_pemda']=OPD;

        $data['user'] = $_SESSION['user'];
        //$data['id_unit'] = $_SESSION['user']->id_unit;
        $data['id_pegawai'] = $_SESSION['user']->id_pegawai;
        $data['id_daerah'] = 1;
        $data['visi'] = $this->renstra_aktif;
        $data['periode'] = $this->renstramodel->getRenstraPeriode();

        $this->addPlugins($this::$PLUGINS_SELECT2);
        $this->addPlugins($this::$PLUGINS_D3_ORG_CHART);
        $this->addPlugins($this::$PLUGINS_SWEETALERT);
        $this->addScript(base_url("assets/apps/sakip/cascading_draft.js")."?v=".filemtime(FCPATH."assets/apps/sakip/cascading_draft.js"));
        $this->show('sakip/cascading_draft', $data);
    }

    public function tree_cascading(){
        $period = $this->request->getGet('id_renstra');
        $unit = $this->request->getGet('id_unit');
        if (!is_string($period) || $period === '' || !$this->allowedUnit($unit, true)) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Periode atau perangkat daerah tidak dapat diakses.']);
        }
        return $this->response->setJSON((new RenstraDraftModel())->getDraft(['id_renstra' => $period, 'id_unit' => $unit]));
    }

    public function select_draft(){
        return $this->tree_cascading();
    }

    public function save(){
        if (!$this->verifyWrite()) {
            return $this->response->setStatusCode(405)->setJSON($this->failed);
        }
        $input = $this->request->getPost();
        $period = $input['id_renstra'] ?? null;
        $unit = $input['id_unit'] ?? null;
        $parent = $input['id_parent'] ?? null;
        $id = $input['id_draft_renstra'] ?? '';
        $description = $input['uraian'] ?? null;
        $indicator = $input['indikator'] ?? '';
        if (!is_string($period) || $period === '' || !$this->allowedUnit($unit)
            || !is_string($id) || !is_string($parent) || $parent === ''
            || !is_string($description) || trim($description) === '' || !is_string($indicator)) {
            return $this->failure('Pilih induk dan lengkapi uraian simpul.');
        }

        return $this->changeDraft($period, function ($db) use ($period, $unit, $id, $parent, $description, $indicator) {
            $model = new RenstraDraftModel();
            $nodes = array_column($model->getDraft(['id_renstra' => $period, 'id_unit' => $unit]), null, 'id_draft_renstra');
            $existing = $nodes[$id] ?? null;
            if ($id !== '' && !$existing) {
                return 'Simpul tidak ditemukan pada periode dan perangkat daerah ini.';
            }
            if ($parent === '0' && $nodes && (!$existing || !in_array($existing->id_parent, [null, '', '0'], true))) {
                return 'Pilih induk dari pohon kinerja yang sudah ada.';
            }
            if ($parent !== '0' && !isset($nodes[$parent]) && (!$existing || $existing->id_parent !== $parent)) {
                return 'Induk harus berasal dari periode dan perangkat daerah yang sama.';
            }
            $seen = [$id => true];
            for ($ancestor = $parent; isset($nodes[$ancestor]); $ancestor = $nodes[$ancestor]->id_parent) {
                if (isset($seen[$ancestor])) {
                    return 'Simpul tidak dapat memakai dirinya atau turunannya sebagai induk.';
                }
                $seen[$ancestor] = true;
            }

            $order = 0;
            if ($existing && ($existing->id_parent ?: '0') === $parent) {
                $order = (int) $existing->urut;
            } else {
                foreach ($nodes as $node) {
                    if (($node->id_parent ?: '0') === $parent) {
                        $order = max($order, (int) $node->urut);
                    }
                }
                if ($order === 2147483647) {
                    return 'Batas nomor urut untuk induk ini sudah tercapai.';
                }
                $order++;
            }
            $data = [
                'id_parent' => $parent === '0' ? null : $parent,
                'urut' => $order,
                'uraian' => trim($description),
                'indikator' => '',
                'user_id' => $_SESSION['user']->id_user,
                'last_update' => date('Y-m-d H:i:s'),
            ];
            if ($existing) {
                if (!$model->update($id, $data)) return $this->failed['message'];
            } else {
                $id = bin2hex(random_bytes(16));
                if (!$model->insert($data + ['id_draft_renstra'=>$id, 'id_renstra'=>$period,
                    'id_unit'=>$unit, 'id_daerah'=>1])) return $this->failed['message'];
            }
            $last = 0;
            foreach ($nodes as $node) {
                if ($node->id_parent === $id) $last = max($last, (int) $node->urut);
            }
            foreach (preg_split('/\s*\R\s*/u', trim($indicator), -1, PREG_SPLIT_NO_EMPTY) as $title) {
                if (!$model->insert([
                    'id_draft_renstra'=>bin2hex(random_bytes(16)), 'id_parent'=>$id,
                    'kategori'=>'INDIKATOR', 'uraian'=>$title, 'urut'=>++$last,
                    'id_renstra'=>$period, 'id_unit'=>$unit, 'id_daerah'=>$existing->id_daerah ?? 1,
                    'user_id'=>$data['user_id'], 'last_update'=>$data['last_update']
                ])) return $this->failed['message'];
            }
            return $this->success;
        });
    }

    public function delete(){
        if (!$this->verifyWrite()) {
            return $this->response->setStatusCode(405)->setJSON($this->failed);
        }
        $id = $this->request->getPost('id');
        $model = new RenstraDraftModel();
        $node = is_string($id) && $id !== '' ? $model->find($id) : null;
        if (!$node || !$this->allowedUnit($node->id_unit)) {
            return $this->failure('Simpul tidak ditemukan pada perangkat daerah ini.');
        }
        return $this->changeDraft($node->id_renstra, function ($db) use ($model, $id) {
            if ($db->table('renstra_draft')->where('id_parent', $id)->countAllResults()) {
                return 'Pindahkan atau hapus simpul anak terlebih dahulu.';
            }
            return $model->delete($id) ? $this->delete : $this->failed['message'];
        });
    }

    private function changeDraft(string $period, callable $change)
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $row = $db->query('SELECT id_renstra FROM renstra WHERE id_renstra = ? FOR UPDATE', [$period])->getRow();
            $result = $row ? $change($db) : 'Periode Renstra tidak ditemukan.';
            if (is_array($result) && $db->transStatus() && $db->transCommit()) {
                return $this->response->setJSON($result);
            }
        } catch (\Throwable $error) {
            log_message('error', 'Penyimpanan pohon kinerja gagal: {message}', ['message' => $error->getMessage()]);
        }
        $db->transRollback();
        return $this->failure(isset($result) && is_string($result) ? $result : $this->failed['message']);
    }

    private function allowedUnit($unit, bool $read = false): bool
    {
        $user = $_SESSION['user'];
        return is_string($unit) && $unit !== '' && ((int) $user->id_role === 1 || ($read && \App\Filters\AksesInspektorat::active()) || $unit === $user->id_unit)
            && \Config\Database::connect()->table('m_unit')->where(['id_unit' => $unit, 'is_aktif' => 1])->countAllResults() > 0;
    }

    private function verifyWrite(): bool
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return false;
        }
        \Config\Services::security()->verify($this->request);
        $this->response->setHeader('X-Draft-CSRF-Hash', csrf_hash());
        return true;
    }

    private function failure(string $message)
    {
        return $this->response->setJSON(['status' => false, 'message' => $message]);
    }
}
