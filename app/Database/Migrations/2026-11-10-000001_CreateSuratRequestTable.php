<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuratRequestTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
            'nik' => ['type' => 'CHAR', 'constraint' => 16],
            'no_whatsapp' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tipe_surat' => ['type' => 'VARCHAR', 'constraint' => 50],
            'keperluan' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'catatan_admin' => ['type' => 'TEXT', 'null' => true],
            'warga_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'surat_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'processed_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'wa_sent_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->addKey('nik');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('warga_id', 'sipedes_warga', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('surat_id', 'sipedes_surat', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('sipedes_surat_requests', true);
    }

    public function down()
    {
        $this->forge->dropTable('sipedes_surat_requests', true);
    }
}
