<?php

namespace App\Controllers;

use App\Models\LaporanPublikModel;
use App\Models\RenstraModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Services;

class LaporanPublik extends BaseController
{
    public const UPLOAD_ENABLED = false;
    private const MAX_BYTES = 15 * 1024 * 1024;

    public function index()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        $model = new LaporanPublikModel();
        $data = [
            'user' => session()->get('user'),
            'units' => (new RenstraModel())->findUnit(),
            'ready' => $model->available(),
            'documents' => $model->documents(),
            'existingDocuments' => $model->existingDocuments(),
        ];
        $this->show('sakip/laporan_publik', $data);
    }

    public function unggah()
    {
        if ($denied = $this->checkAccess()) {
            return $denied;
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405);
        }
        Services::security()->verify($this->request);
        $return = redirect()->to(base_url('sakip/laporan-publik'))->withCookies();
        $model = new LaporanPublikModel();
        if (!$model->available()) {
            return $return->with('laporan_error', 'Penyimpanan dokumen publik belum tersedia.');
        }
        if ($this->request->getPost('sumber') === 'dokumen') {
            return $this->publishExisting($model, $return);
        }
        $unit = $this->request->getPost('unit');
        $type = $this->request->getPost('jenis');
        $year = $this->request->getPost('tahun');
        $units = array_column((new RenstraModel())->findUnit(), null, 'id_unit');
        if (!is_string($unit) || !isset($units[$unit]) || !is_string($type) || !isset(LaporanPublikModel::TYPES[$type])
            || !is_string($year) || !preg_match('/^[0-9]{4}$/D', $year) || (int) $year < 2000 || (int) $year > (int) date('Y') + 1
            || $this->request->getPost('ditandatangani') !== '1') {
            return $return->withInput()->with('laporan_error', 'Pilih perangkat daerah, jenis, dan tahun yang valid, lalu konfirmasi dokumen sudah ditandatangani.');
        }

        $upload = $this->request->getFile('pdf');
        if (!$upload || !$upload->isValid() || $upload->getSize() > self::MAX_BYTES
            || $upload->getMimeType() !== 'application/pdf'
            || file_get_contents($upload->getTempName(), false, null, 0, 5) !== '%PDF-') {
            return $return->withInput()->with('laporan_error',
                'Unggah PDF yang valid. Batas aplikasi 15 MB dan batas unggahan server saat ini ' . ini_get('upload_max_filesize') . '.');
        }

        $file = bin2hex(random_bytes(16)) . '.pdf';
        $path = $model->filePath($file);
        try {
            $upload->move(dirname($path), $file);
            if (is_file($path) && $model->publish($unit, $type, (int) $year, $file, (string) session()->get('user')->id_user)) {
                return $return->with('laporan_success', 'Dokumen sudah tersedia di halaman utama.');
            }
        } catch (\Throwable $error) {
            log_message('error', 'Unggahan laporan publik gagal: {message}', ['message' => $error->getMessage()]);
        }
        if (is_file($path)) {
            unlink($path);
        }
        return $return->withInput()->with('laporan_error', 'Dokumen gagal disimpan. Coba unggah kembali.');
    }

    public function unduh(string $id)
    {
        if (!ctype_digit($id)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $model = new LaporanPublikModel();
        $document = $model->document($id);
        if (!$document || !isset(LaporanPublikModel::TYPES[$document->jenis])
            || !preg_match('/^[0-9a-f]{32}\.pdf$/D', $document->berkas)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $path = $model->filePath($document->berkas);
        if (!is_file($path) || !is_readable($path)) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->downloadFile($document, $path);
    }

    public function unduhDokumen(string $id)
    {
        $model = new LaporanPublikModel();
        $document = $model->publicDocuments($id)[0] ?? null;
        $path = $document ? $model->existingPath($document->path_dokumen) : null;
        if (!$path) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->downloadFile($document, $path);
    }

    private function downloadFile(object $document, string $path)
    {
        $unit = preg_replace('/[^a-zA-Z0-9_-]/', '-', $document->id_unit);
        $category = $document->category ?? LaporanPublikModel::TYPES[$document->jenis];
        $name = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $category);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return $this->response->download($path, null, true)
            ->setFileName($name . '-' . $document->tahun . '-' . $unit . '.' . $extension)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'no-cache, must-revalidate');
    }

    private function publishExisting(LaporanPublikModel $model, $return)
    {
        $id = $this->request->getPost('dokumen');
        if (!is_string($id) || $id === '' || $this->request->getPost('ditandatangani') !== '1') {
            return $return->withInput()->with('laporan_error', 'Pilih dokumen dan konfirmasi bahwa berkas sudah ditandatangani.');
        }
        $document = $model->existingDocuments($id)[0] ?? null;
        $source = $document ? $model->existingPath($document->path_dokumen) : null;
        if (!$source || (new \CodeIgniter\Files\File($source))->getMimeType() !== 'application/pdf'
            || file_get_contents($source, false, null, 0, 5) !== '%PDF-') {
            return $return->withInput()->with('laporan_error', 'Berkas LKjIP atau PK yang dipilih tidak tersedia atau bukan PDF yang valid.');
        }

        $file = bin2hex(random_bytes(16)) . '.pdf';
        $path = $model->filePath($file);
        try {
            $directory = dirname($path);
            if ((is_dir($directory) || mkdir($directory, 0755, true) || is_dir($directory))
                && copy($source, $path)
                && $model->publish($document->id_unit, $document->jenis, (int) $document->tahun, $file, (string) session()->get('user')->id_user)) {
                return $return->with('laporan_success', 'Dokumen sudah tersedia di halaman utama.');
            }
        } catch (\Throwable $error) {
            log_message('error', 'Penerbitan laporan publik gagal: {message}', ['message' => $error->getMessage()]);
        }
        if (is_file($path)) {
            unlink($path);
        }
        return $return->withInput()->with('laporan_error', 'Dokumen gagal diterbitkan. Coba kembali.');
    }

    private function checkAccess()
    {
        if (!self::UPLOAD_ENABLED) {
            return $this->response->setStatusCode(404)->setBody('Menu unggah laporan publik sementara dinonaktifkan.');
        }
        $user = session()->get('user');
        if (!$user) {
            return redirect()->to(base_url('auth'));
        }
        if ((int) ($user->id_role ?? 0) !== 1) {
            return $this->response->setStatusCode(403)->setBody('Pengunggahan dokumen publik memerlukan akun admin SAKIP.');
        }
        return null;
    }
}
