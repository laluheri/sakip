<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AksesKepalaDaerah implements FilterInterface
{
    public const ROLE = 4;

    public function before(RequestInterface $request, $arguments = null)
    {
        if (empty($_COOKIE[config('App')->sessionCookieName]) && empty($_SESSION['user'])) {
            return null;
        }
        if ((int) (session()->get('user')->id_role ?? 0) !== self::ROLE) {
            return null;
        }

        $path = trim($request->uri->getPath(), '/');
        if (in_array($path, ['', 'kepala-daerah/catatan', 'kepala-daerah/catatan/simpan', 'auth/logout'], true)
            || preg_match('~^laporan-publik/(unduh|dokumen)/[^/]+$~D', $path)) {
            return null;
        }
        if (strtolower($request->getMethod()) === 'get') {
            return redirect()->to(base_url('kepala-daerah/catatan'));
        }
        return service('response')->setStatusCode(403)->setBody('Akun Kepala Daerah hanya dapat menyimpan catatan realisasi.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
