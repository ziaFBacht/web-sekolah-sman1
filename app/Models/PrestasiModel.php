<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table            = 'prestasi_siswa';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id', 
        'judul_prestasi', 
        'kategori', 
        'deskripsi_singkat', 
        'link_drive', 
        'status'
    ];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Fungsi untuk menarik data prestasi berserta nama siswa yang mengajukan
    public function getPrestasiWithUser($userId = null)
    {
        $builder = $this->select('prestasi_siswa.*, users.username, siswa.nama_lengkap, siswa.nisn')
                        ->join('users', 'users.id = prestasi_siswa.user_id')
                        ->join('siswa', 'siswa.user_id = users.id', 'left')
                        ->orderBy('prestasi_siswa.created_at', 'DESC');
                        
        if ($userId) {
            $builder->where('prestasi_siswa.user_id', $userId);
        }
        
        return $builder->findAll();
    }
}