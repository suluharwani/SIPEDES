<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratModel extends Model
{
    protected $table = 'sipedes_surat';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'warga_id', 'tipe', 'nomor', 'keperluan', 'keterangan',
        'tanggal_terbit', 'pejabat_nama', 'pejabat_jabatan', 'created_by',
    ];
    protected $useTimestamps = true;

    public const TIPES = [
        'domisili' => 'Surat Keterangan Domisili',
        'usaha' => 'Surat Keterangan Usaha',
        'tidak_mampu' => 'Surat Keterangan Tidak Mampu',
        'izin_keramaian' => 'Surat Pengantar Izin Keramaian',
        'kematian' => 'Surat Keterangan Kematian',
        'kelahiran' => 'Surat Keterangan Kelahiran',
        'keterangan_umum' => 'Surat Keterangan Umum',
        'lainnya' => 'Surat Keterangan Lainnya',
    ];

    public static function label(string $tipe): string
    {
        return self::TIPES[$tipe] ?? $tipe;
    }

    public function withWarga()
    {
        return $this->select('sipedes_surat.*, sipedes_warga.nik, sipedes_warga.nama AS nama_warga')
            ->join('sipedes_warga', 'sipedes_warga.id = sipedes_surat.warga_id', 'left');
    }

    public function nextNumber(string $tipe): string
    {
        $year = date('Y');
        $prefixes = [
            'domisili' => 'SK-DOM',
            'usaha' => 'SK-USH',
            'tidak_mampu' => 'SK-TM',
            'izin_keramaian' => 'SK-IK',
            'kematian' => 'SK-KM',
            'kelahiran' => 'SK-KL',
            'keterangan_umum' => 'SK-KU',
        ];
        $prefix = $prefixes[$tipe] ?? 'SK-LN';
        $count = $this->where('tipe', $tipe)
            ->where('YEAR(tanggal_terbit)', $year)
            ->countAllResults();
        return sprintf('%s/%03d/%s', $prefix, $count + 1, $year);
    }
}
