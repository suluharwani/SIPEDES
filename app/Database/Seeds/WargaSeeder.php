<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WargaSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $warga = [
            [
                'nik' => '3374010101900001',
                'nama' => 'Contoh Warga Satu',
                'tempat_lahir' => 'Klambu',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'pekerjaan' => 'Buruh Tani',
                'alamat' => 'Dusun Contoh RT 01',
                'rt' => '01',
                'rw' => '02',
                'kecamatan' => 'Klambu',
                'kab_kota' => 'Grobogan',
                'status_kawin' => 'Kawin',
                'kewarganegaraan' => 'WNI',
                'no_telepon' => '081200000001',
                'email' => 'warga.contoh1@example.com',
            ],
            [
                'nik' => '3374010202920002',
                'nama' => 'Contoh Warga Dua',
                'tempat_lahir' => 'Grobogan',
                'tanggal_lahir' => '1992-02-02',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'pekerjaan' => 'Guru',
                'alamat' => 'Dusun Contoh RT 02',
                'rt' => '02',
                'rw' => '02',
                'kecamatan' => 'Klambu',
                'kab_kota' => 'Grobogan',
                'status_kawin' => 'Belum Kawin',
                'kewarganegaraan' => 'WNI',
                'no_telepon' => '081200000002',
                'email' => 'warga.contoh2@example.com',
            ],
        ];
        foreach ($warga as $w) {
            $w['created_at'] = $w['updated_at'] = $now;
            $existing = $this->db->table('sipedes_warga')->where('nik', $w['nik'])->get()->getRowArray();
            if ($existing) {
                $this->db->table('sipedes_warga')->where('id', $existing['id'])->update($w);
            } else {
                $this->db->table('sipedes_warga')->insert($w);
            }
        }
    }
}
