<?php

namespace App\Controllers;
use App\Models\AuthModel;
use App\Models\ValidasiRenstraOpdModel;
use App\Filters\AksesKepalaDaerah;

class Auth extends BaseController
{

    protected $format    = 'json';
    protected $session;
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->session->start();
        $this->auth = new AuthModel();
    }

    public function index()
    {

        return view('auth');
    }

    public function dologin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        if (!is_string($username) || trim($username) === '' || !is_string($password) || $password === '') {
            $output = [
                'status' => false,
                'message' => 'Form tidak lengkap, Mohon ulangi kembali'
            ];
            return $this->response->setJSON($output, 400);
        }

        $user = $this->auth->find(['username' => trim($username), 'is_aktif' => 1]);
        if (!$user || !password_verify($password, (string) $user->password)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Username atau password tidak sesuai, atau akun belum aktif.',
            ]);
        }
        unset($user->password);
        if (session_status() === PHP_SESSION_ACTIVE) {
            $this->session->regenerate();
        }
        $this->session->set('user', $user);
        return $this->response->setJSON([
            'status' => 'ok',
            'message' => 'Selamat datang, ' . $user->nama,
            'redirect' => [
                AksesKepalaDaerah::ROLE => '/kepala-daerah/catatan',
                ValidasiRenstraOpdModel::ROLE => '/validasi-renstra',
            ][(int) $user->id_role] ?? '/apps/dashboard',
        ]);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(site_url());
    }

    private function generateHash($password)
    {
        if (defined("CRYPT_BLOWFISH") && CRYPT_BLOWFISH) {
            $salt = '$2y$11$' . substr(md5(uniqid(rand(), true)), 0, 22);
            return crypt($password, $salt);
        }
    }
}
