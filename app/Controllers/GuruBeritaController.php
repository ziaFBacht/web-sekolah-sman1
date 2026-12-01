<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\AuditLogModel;

class GuruBeritaController extends BaseController
{
    protected $auditLog;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        session(); 
        $this->auditLog = new AuditLogModel();
        helper(['url', 'text']);
    }

    private function checkAccess()
    {
        // Pastikan hanya role guru yang bisa mengakses
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'guru') {
            session()->setFlashdata('error', 'Akses ditolak. Silakan login sebagai Guru.');
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAccess()) return redirect()->to('/login');

        $beritaModel = new BeritaModel();
        
        $data = [
            'title'  => 'Manajemen Berita',
            // Guru hanya dapat melihat atau mengelola berita yang mereka buat sendiri
            'berita' => $beritaModel->select('berita.*, users.username as penulis')
                                    ->join('users', 'users.id = berita.user_id', 'left')
                                    ->where('berita.user_id', session()->get('id'))
                                    ->orderBy('berita.created_at', 'DESC')
                                    ->findAll()
        ];

        return view('guru/berita', $data);
    }

    public function store()
    {
        if (!$this->checkAccess()) return redirect()->to('/login');

        $beritaModel = new BeritaModel();
        $fileThumbnail = $this->request->getFile('thumbnail');
        $namaThumbnail = null;

        if ($fileThumbnail && $fileThumbnail->isValid() && !$fileThumbnail->hasMoved()) {
            $namaThumbnail = $fileThumbnail->getRandomName();
            $fileThumbnail->move('uploads/berita', $namaThumbnail);
        }

        $judul = $this->request->getPost('judul');
        
        $beritaModel->insert([
            'judul'     => $judul,
            'slug'      => url_title($judul, '-', true) . '-' . time(),
            'kategori'  => $this->request->getPost('kategori'),
            'subteks'   => $this->request->getPost('subteks'),
            'konten'    => $this->request->getPost('konten'),
            'status'    => $this->request->getPost('status'),
            'thumbnail' => $namaThumbnail,
            'user_id'   => session()->get('id') // Catat user_id pembuat
        ]);
        
        $newBeritaId = $beritaModel->getInsertID();
        $this->auditLog->recordLog('INSERT', 'berita', $newBeritaId, $judul);
        
        return redirect()->to('/guru/berita')->with('success', 'Berita berhasil diterbitkan.');
    }

    public function update()
    {
        if (!$this->checkAccess()) return redirect()->to('/login');

        $beritaModel = new BeritaModel();
        $id = $this->request->getPost('id');
        
        // Verifikasi bahwa berita ini milik guru yang bersangkutan
        $berita = $beritaModel->find($id);
        if ($berita['user_id'] != session()->get('id')) {
             return redirect()->to('/guru/berita')->with('error', 'Anda tidak memiliki hak untuk mengubah berita ini.');
        }

        $judul = $this->request->getPost('judul');
        $fileThumbnail = $this->request->getFile('thumbnail');
        $oldThumbnail = $this->request->getPost('old_thumbnail');
        $namaThumbnail = $oldThumbnail;

        if ($fileThumbnail && $fileThumbnail->isValid() && !$fileThumbnail->hasMoved()) {
            if ($oldThumbnail && file_exists('uploads/berita/' . $oldThumbnail)) {
                unlink('uploads/berita/' . $oldThumbnail);
            }
            $namaThumbnail = $fileThumbnail->getRandomName();
            $fileThumbnail->move('uploads/berita', $namaThumbnail);
        }

        $beritaModel->update($id, [
            'judul'     => $judul,
            'kategori'  => $this->request->getPost('kategori'),
            'subteks'   => $this->request->getPost('subteks'),
            'konten'    => $this->request->getPost('konten'),
            'status'    => $this->request->getPost('status'),
            'thumbnail' => $namaThumbnail
        ]);

        $this->auditLog->recordLog('UPDATE', 'berita', $id, $judul);

        return redirect()->to('/guru/berita')->with('success', 'Berita berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!$this->checkAccess()) return redirect()->to('/login');

        $beritaModel = new BeritaModel();
        $berita = $beritaModel->find($id);
        
        if ($berita && $berita['user_id'] == session()->get('id')) {
            if ($berita['thumbnail'] && file_exists('uploads/berita/' . $berita['thumbnail'])) {
                unlink('uploads/berita/' . $berita['thumbnail']);
            }
            
            $beritaModel->delete($id);
            $this->auditLog->recordLog('DELETE', 'berita', $id, $berita['judul']);
            return redirect()->to('/guru/berita')->with('success', 'Berita berhasil dihapus.');
        }

        return redirect()->to('/guru/berita')->with('error', 'Gagal menghapus atau data tidak ditemukan.');
    }
}