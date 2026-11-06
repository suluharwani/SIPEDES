<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWargaTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nik' => ['type' => 'CHAR', 'constraint' => 16],
            'nik_temp' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
            'tempat_lahir' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tanggal_lahir' => ['type' => 'DATE', 'null' => true],
            'jenis_kelamin' => ['type' => 'ENUM', 'constraint' => ['L', 'P'], 'null' => true],
            'agama' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'pekerjaan' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'alamat' => ['type' => 'TEXT', 'null' => true],
            'rt' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'rw' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'kecamatan' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'kab_kota' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status_kawin' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'kewarganegaraan' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'WNI'],
            'no_telepon' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nik');
        $this->forge->addUniqueKey('nik_temp');
        $this->forge->createTable('sipedes_warga');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'warga_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tipe' => ['type' => 'VARCHAR', 'constraint' => 50],
            'nomor' => ['type' => 'VARCHAR', 'constraint' => 50],
            'keperluan' => ['type' => 'TEXT', 'null' => true],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'tanggal_terbit' => ['type' => 'DATE', 'null' => false],
            'pejabat_nama' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'pejabat_jabatan' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('warga_id', 'sipedes_warga', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addKey(['warga_id', 'tipe']);
        $this->forge->createTable('sipedes_surat');
    }

    public function down()
    {
        $this->forge->dropTable('sipedes_surat', true);
        $this->forge->dropTable('sipedes_warga', true);
    }
}
