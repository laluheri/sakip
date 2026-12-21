<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AksesInspektorat implements FilterInterface
{
    public const ROLE = 6;

    // The legacy grids and document generators also use POST for reads.
    private const READ = [
        'home' => 'index',
        'auth' => 'logout index',
        'apps' => 'index dashboard gridrekapcapaian get_setting_renstra get_data get_detail get_urut get_unit get_daerah get_unsur get_unsur_unit visi',
        'renstra/visi' => 'index grid get_data get_periode_renstra',
        'renstra/laporan' => 'index getlaporan capaian detail getdetaillaporan capaians',
        'sakip/draft' => 'index tree_cascading select_draft',
        'sakip/rencana' => 'index rpjmd renstra rkt rkt_bulanan anggaran grid get_variabel',
        'sakip/capaian' => 'tahunan triwulan anggaran bulanan anggaranb grid gridanggaran gridbulan',
        'sakip/progress' => 'bulanan anggaran capaian rekap gridrekap grid_variabel variabel',
        'sakip/laporan' => 'tahunan rpjmd renstra evaluasi grid gridrangking rangking cascading tree_cascading indikator_cascading progress lkjip lkjip_generate lkjip_file dokumen griddokumen pk generate_pk',
        'laporanpublik' => 'unduh unduhdokumen',
        'module/master' => 'unit gridunit satuan gridsatuan pejabat users setting nomenklatur',
        'validasirenstraopd' => 'index',
        'validasirealisasi' => 'index',
        'sakip/emonevrpjmd' => 'index renstra',
        'sakip/inspektorat' => 'index lke nilailhe dokumen',
    ];

    public static function active(): bool
    {
        return (int) ($_SESSION['user']->id_role ?? 0) === self::ROLE;
    }

    public static function canReadAll(): bool
    {
        return in_array((int) ($_SESSION['user']->id_role ?? 0), [1, self::ROLE], true);
    }

    public static function evaluation(): bool
    {
        return strcasecmp(ltrim(service('router')->controllerName(), '\\'), \App\Controllers\Sakip\Inspektorat::class) === 0;
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        if (empty($_COOKIE[config('App')->sessionCookieName]) && empty($_SESSION['user'])) return;
        $user = session()->get('user');
        if (!self::active()) return;

        $router = service('router');
        $class = strtolower(str_replace('\\', '/', ltrim($router->controllerName(), '\\')));
        $method = strtolower($router->methodName());
        $verb = strtolower($request->getMethod());
        $reads = self::READ[substr($class, strlen('app/controllers/'))] ?? '';
        $read = strpos($class, 'app/controllers/') === 0 && in_array($verb, ['get','post'], true)
            && in_array($method, explode(' ', $reads), true) && $method !== '';
        $write = self::evaluation() && $verb === 'post'
            && in_array($method, ['simpan','simpanlke','simpannilailhe','simpandokumen'], true);
        $db = \Config\Database::connect();
        if (($read || $write) && $db->table('coms_user')
            ->where(['id_user' => $user->id_user, 'id_role' => self::ROLE, 'is_aktif' => 1])->countAllResults()) {
            // Limit the shared MariaDB connection for the entire read request.
            if ($read && $class !== 'app/controllers/home' && !$db->query('SET SESSION TRANSACTION READ ONLY')) {
                return service('response')->setStatusCode(503);
            }
            return;
        }
        return service('response')->setStatusCode(403)->setBody('Akses Inspektorat hanya untuk membaca data dan mengelola evaluasi.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
