<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratRequestModel extends Model
{
    protected $table = 'sipedes_surat_requests';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'tracking_code', 'nama', 'nik', 'no_whatsapp', 'tipe_surat', 'keperluan',
        'status', 'catatan_admin', 'warga_id', 'surat_id',
        'processed_by', 'wa_sent_at',
    ];
    protected $useTimestamps = true;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu',
        self::STATUS_APPROVED => 'Disetujui',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    protected $validationRules = [
        'nama' => 'required|min_length[3]|max_length[150]',
        'nik' => 'required|exact_length[16]|numeric',
        'no_whatsapp' => 'required|min_length[9]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
        'tipe_surat' => 'required|max_length[50]',
        'keperluan' => 'permit_empty|max_length[2000]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'nik' => [
            'required' => 'NIK wajib diisi.',
            'exact_length' => 'NIK harus 16 digit.',
            'numeric' => 'NIK harus berupa angka.',
        ],
        'no_whatsapp' => [
            'required' => 'Nomor WhatsApp wajib diisi.',
            'regex_match' => 'Format nomor WhatsApp tidak valid.',
        ],
        'tipe_surat' => [
            'required' => 'Jenis surat wajib dipilih.',
        ],
    ];

    public static function statusLabel(string $status): string
    {
        return self::STATUSES[$status] ?? $status;
    }

    public static function normalizeWhatsapp(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }
        return $digits;
    }

    public static function waLink(string $number, string $message = ''): string
    {
        $normalized = self::normalizeWhatsapp($number);
        $url = 'https://wa.me/' . $normalized;
        if ($message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }
        return $url;
    }

    public function pendingCount(): int
    {
        return $this->where('status', self::STATUS_PENDING)->countAllResults();
    }

    public function generateTrackingCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $db = \Config\Database::connect();
        do {
            $rand = '';
            for ($i = 0; $i < 8; $i++) {
                $rand .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $code = 'SR-' . $rand;
            $exists = $db->table($this->table)->where('tracking_code', $code)->countAllResults() > 0;
        } while ($exists);
        return $code;
    }

    public function findByTrackingCode(string $code): ?array
    {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return null;
        }
        $result = $this->where('tracking_code', $code)->first();
        return $result ?: null;
    }

    public static function maskNik(?string $nik): string
    {
        $nik = trim((string) $nik);
        $len = strlen($nik);
        if ($len <= 4) {
            return $nik;
        }
        return str_repeat('*', $len - 4) . substr($nik, -4);
    }

    public static function maskWhatsapp(?string $number): string
    {
        $n = preg_replace('/\D+/', '', (string) $number) ?? '';
        $len = strlen($n);
        if ($len <= 4) {
            return $n;
        }
        return substr($n, 0, 3) . str_repeat('*', max(0, $len - 7)) . substr($n, -4);
    }
}
