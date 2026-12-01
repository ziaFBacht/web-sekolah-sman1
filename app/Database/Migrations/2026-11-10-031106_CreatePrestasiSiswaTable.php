<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePrestasiSiswaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // ID siswa yang mengajukan
            'judul_prestasi'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'kategori'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'deskripsi_singkat' => ['type' => 'TEXT'],
            'link_drive'        => ['type' => 'VARCHAR', 'constraint' => 255], // Tempat menaruh link sertifikat/foto
            'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected'], 'default' => 'pending'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        
        // (Opsional) Relasi ke tabel users
        // $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('prestasi_siswa');
    }

    public function down()
    {
        $this->forge->dropTable('prestasi_siswa');
    }
}