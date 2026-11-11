<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTrackingCodeToSuratRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('sipedes_surat_requests', [
            'tracking_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'id',
            ],
        ]);

        $rows = $this->db->table('sipedes_surat_requests')->select('id')->where('tracking_code', null)->get()->getResultArray();
        foreach ($rows as $row) {
            $code = $this->generateCode();
            $this->db->table('sipedes_surat_requests')->where('id', $row['id'])->update(['tracking_code' => $code]);
        }

        $this->db->query('ALTER TABLE `sipedes_surat_requests` ADD UNIQUE INDEX `uq_surat_requests_tracking_code` (`tracking_code`)');
    }

    public function down()
    {
        try {
            $this->db->query('ALTER TABLE `sipedes_surat_requests` DROP INDEX `uq_surat_requests_tracking_code`');
        } catch (\Throwable $e) {
            // index may not exist
        }
        $this->forge->dropColumn('sipedes_surat_requests', 'tracking_code');
    }

    private function generateCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $rand = '';
            for ($i = 0; $i < 8; $i++) {
                $rand .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $code = 'SR-' . $rand;
            $exists = $this->db->table('sipedes_surat_requests')->where('tracking_code', $code)->countAllResults() > 0;
        } while ($exists);
        return $code;
    }
}
