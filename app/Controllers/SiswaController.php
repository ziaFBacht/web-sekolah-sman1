<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\PrestasiModel;

class SiswaController extends BaseController
{
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface$logger)
    {
        parent::initController($request, $response,$logger);
        session();
    }

    public function index()
    {
        // Pastikan yang login benar-benar siswa
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'siswa') {
            return redirect()->to('/login');
        }

        $siswaModel = new SiswaModel();$prestasiModel = new PrestasiModel();
        
        $nisn = session()->get('username');$userId = session()->get('id');

        $profilSiswa = $siswaModel->where('nisn',$nisn)->first();

        $data = [
            'title' => 'Dashboard Siswa',
            'username' => $nisn,
            'profil' => $profilSiswa,
            // Tarik riwayat pengajuan prestasi khusus untuk siswa yang sedang login
            'riwayat_prestasi' => $prestasiModel->where('user_id',$userId)->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('siswa/dashboard', $data);
    }
    
    public function storePrestasi()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'siswa') {
            return redirect()->to('/login');
        }

        $prestasiModel = new PrestasiModel();$data = [
            'user_id'           => session()->get('id'),
            'judul_prestasi'    => $this->request->getPost('judul_prestasi'),
            'kategori'          => $this->request->getPost('kategori'),
            'deskripsi_singkat' => $this->request->getPost('deskripsi_singkat'),
            'link_drive'        => $this->request->getPost('link_drive'),
            'status'            => 'pending' // Status otomatis awal
        ];

        $prestasiModel->insert($data);

        return redirect()->to('/siswa/dashboard')->with('success', 'Prestasi berhasil diajukan dan sedang menunggu review Guru/Admin.');
    }
}