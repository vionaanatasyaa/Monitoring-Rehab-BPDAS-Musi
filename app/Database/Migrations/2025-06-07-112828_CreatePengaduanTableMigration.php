<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengaduanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'null'           => true, // Izinkan NULL jika user_id tidak wajib
            ],
            'nama_pengirim' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'subjek' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'isi_pesan' => [
                'type' => 'TEXT',
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengaduan');

        // Tambahkan baris ini setelah createTable
        die('Tabel pengaduan berhasil di-create (seharusnya)! Periksa database Anda.');
    }

    public function down()
    {
        $this->forge->dropTable('pengaduan');
    }
}