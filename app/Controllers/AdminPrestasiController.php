<?php

namespace App\Controllers;

use App\Models\PrestasiModel;
use App\Models\AuditLogModel;

class AdminPrestasiController extends BaseController
{
    protected $auditLog;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        session();
        $this->auditLog = new AuditLogModel();
    }

    private function checkAccess()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak.');
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAccess()) return redirect()->to('/login');

        $prestasiModel = new PrestasiModel();
        
        $data = [
            'title'    => 'Review Prestasi Siswa',
            // Memanggil fungsi getPrestasiWithUser() yang sudah kita buat di PrestasiModel
            'prestasi' => $prestasiModel->getPrestasiWithUser() 
        ];

        return view('admin/prestasi', $data);
    }

    public function approve($id)
    {
        if (!$this->checkAccess()) return redirect()->to('/login');
        
        $prestasiModel = new PrestasiModel();
        $prestasi = $prestasiModel->find($id);

        if ($prestasi) {
            $prestasiModel->update($id, ['status' => 'approved']);
            $this->auditLog->recordLog('UPDATE', 'prestasi_siswa', $id, 'Approve: ' . $prestasi['judul_prestasi']);
            return redirect()->to('/admin/prestasi')->with('success', 'Prestasi berhasil disetujui!');
        }

        return redirect()->to('/admin/prestasi')->with('error', 'Data tidak ditemukan.');
    }

    public function reject($id)
    {
        if (!$this->checkAccess()) return redirect()->to('/login');
        
        $prestasiModel = new PrestasiModel();
        $prestasi = $prestasiModel->find($id);

        if ($prestasi) {
            $prestasiModel->update($id, ['status' => 'rejected']);
            $this->auditLog->recordLog('UPDATE', 'prestasi_siswa', $id, 'Reject: ' . $prestasi['judul_prestasi']);
            return redirect()->to('/admin/prestasi')->with('success', 'Prestasi telah ditolak.');
        }

        return redirect()->to('/admin/prestasi')->with('error', 'Data tidak ditemukan.');
    }
}