<?php

namespace App\Models;

use CodeIgniter\Model;

class WargaModel extends Model
{
    protected $table = 'sipedes_warga';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'nik', 'nik_temp', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama',
        'pekerjaan', 'alamat', 'rt', 'rw', 'kecamatan', 'kab_kota', 'status_kawin',
        'kewarganegaraan', 'no_telepon', 'email',
    ];
    protected $useTimestamps = true;
    protected $validationRules = [
        'nik' => 'required|exact_length[16]|is_unique[sipedes_warga.nik,id,{id}]|regex_match[/^[0-9]{16}$/]',
        'nama' => 'required|max_length[150]',
    ];

    public function withSuratCount()
    {
        return $this->select('sipedes_warga.*, (SELECT COUNT(*) FROM sipedes_surat WHERE warga_id = sipedes_warga.id) AS jumlah_surat');
    }

    public function findByNik(string $nik)
    {
        return $this->where('nik', $nik)->first();
    }
}
