<?php

namespace App\Filters;

use App\Models\ValidasiRenstraOpdModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AksesPimpinanOpd implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (empty($_COOKIE[config('App')->sessionCookieName]) && empty($_SESSION['user'])) {
            return null;
        }
        if ((int) (session()->get('user')->id_role ?? 0) !== ValidasiRenstraOpdModel::ROLE) {
            return null;
        }
        $path = trim($request->uri->getPath(), '/');
        if (in_array($path, ['', 'validasi-renstra', 'validasi-renstra/putuskan', 'validasi-realisasi', 'validasi-realisasi/putuskan', 'auth/logout'], true)
            || preg_match('~^laporan-publik/(unduh|dokumen)/[^/]+$~D', $path)) {
            return null;
        }
        if (strtolower($request->getMethod()) === 'get') {
            return redirect()->to(base_url('validasi-renstra'));
        }
        return service('response')->setStatusCode(403)->setBody('Akun Pimpinan OPD hanya dapat memberi keputusan validasi.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
