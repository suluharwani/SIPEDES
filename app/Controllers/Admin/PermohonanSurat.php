<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SuratModel;
use App\Models\SuratRequestModel;
use App\Models\WargaModel;

class PermohonanSurat extends BaseController
{
    protected SuratRequestModel $model;

    public function __construct()
    {
        $this->model = new SuratRequestModel();
    }

    public function index()
    {
        return view('admin/permohonan_surat_list', [
            'statuses' => SuratRequestModel::STATUSES,
        ]);
    }

    public function datatables()
    {
        $req = $this->request;
        $draw = (int) $req->getGet('draw');
        $start = (int) $req->getGet('start');
        $length = (int) $req->getGet('length');
        $search = (string) $req->getGet('search[value]');
        $status = (string) $req->getGet('status');
        $orderCol = (int) $req->getGet('order[0][column]');
        $orderDir = $req->getGet('order[0][dir]') === 'asc' ? 'ASC' : 'DESC';
        $columns = ['created_at', 'tracking_code', 'nama', 'nik', 'no_whatsapp', 'tipe_surat', 'status', 'id'];
        $orderBy = $columns[$orderCol] ?? 'created_at';

        $base = $this->model->builder();
        $filtered = $this->model->builder();
        if ($status && isset(SuratRequestModel::STATUSES[$status])) {
            $filtered->where('status', $status);
        }
        if ($search !== '') {
            $filtered->groupStart()
                ->like('nama', $search)
                ->orLike('nik', $search)
                ->orLike('no_whatsapp', $search)
                ->orLike('tipe_surat', $search)
                ->orLike('keperluan', $search)
                ->orLike('tracking_code', $search)
                ->groupEnd();
        }

        $recordsTotal = $base->countAllResults();
        $recordsFiltered = $filtered->countAllResults(false);
        $data = $filtered->orderBy($orderBy, $orderDir)->get($length > 0 ? $length : 10, $start)->getResultArray();

        $rows = [];
        foreach ($data as $r) {
            $statusLabel = SuratRequestModel::statusLabel($r['status']);
            $badgeClass = 'badge-status badge-' . esc($r['status']);
            $wa = esc($r['no_whatsapp']);
            $kode = esc($r['tracking_code'] ?? '-');
            $rows[] = [
                'created_at' => esc(date('d/m/Y H:i', strtotime($r['created_at']))),
                'kode' => '<code>' . $kode . '</code>',
                'nama' => '<strong>' . esc($r['nama']) . '</strong>',
                'nik' => esc($r['nik']),
                'no_whatsapp' => $wa,
                'tipe' => esc(SuratModel::label($r['tipe_surat'])),
                'status' => '<span class="' . $badgeClass . '">' . esc($statusLabel) . '</span>',
                'aksi' => '<a class="dt-link" href="' . site_url('admin/permohonan-surat/' . $r['id']) . '">Detail</a>',
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $rows,
        ]);
    }

    public function show(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $warga = (new WargaModel())->findByNik($item['nik']);
        $linkedWarga = ! empty($item['warga_id']) ? (new WargaModel())->find($item['warga_id']) : null;
        $surat = ! empty($item['surat_id']) ? (new SuratModel())->find($item['surat_id']) : null;

        return view('admin/permohonan_surat_detail', [
            'item' => $item,
            'warga' => $warga,
            'linkedWarga' => $linkedWarga,
            'surat' => $surat,
            'tipes' => SuratModel::TIPES,
            'statuses' => SuratRequestModel::STATUSES,
        ]);
    }

    public function approve(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($item['status'] !== SuratRequestModel::STATUS_PENDING) {
            return redirect()->to(site_url('admin/permohonan-surat/' . $id))
                ->with('error', 'Permohonan ini sudah diproses sebelumnya.');
        }

        $wargaModel = new WargaModel();
        $warga = $wargaModel->findByNik($item['nik']);
        if (! $warga) {
            $wargaModel->insert([
                'nik' => $item['nik'],
                'nama' => $item['nama'],
                'kewarganegaraan' => 'WNI',
            ]);
            $warga = $wargaModel->findByNik($item['nik']);
        }
        if (! $warga) {
            return redirect()->to(site_url('admin/permohonan-surat/' . $id))
                ->with('error', 'Data warga belum terdaftar dan gagal dibuat otomatis. Silakan tambah data warga terlebih dahulu.');
        }

        $tipe = (string) $this->request->getPost('tipe');
        if (! isset(SuratModel::TIPES[$tipe])) {
            $tipe = $item['tipe_surat'];
        }

        $dataSurat = [
            'warga_id' => $warga['id'],
            'tipe' => $tipe,
            'nomor' => trim((string) $this->request->getPost('nomor')),
            'keperluan' => trim((string) ($this->request->getPost('keperluan') ?? $item['keperluan'])),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'tanggal_terbit' => (string) $this->request->getPost('tanggal_terbit'),
            'pejabat_nama' => trim((string) $this->request->getPost('pejabat_nama')),
            'pejabat_jabatan' => trim((string) $this->request->getPost('pejabat_jabatan')),
        ];

        $approverName = trim((string) (session()->get('admin_name') ?? ''));
        if ($dataSurat['pejabat_nama'] === '' && $approverName !== '') {
            $dataSurat['pejabat_nama'] = $approverName;
        }

        $rules = [
            'tipe' => 'required|in_list[' . implode(',', array_keys(SuratModel::TIPES)) . ']',
            'nomor' => 'permit_empty|max_length[50]',
            'keperluan' => 'permit_empty|max_length[2000]',
            'keterangan' => 'permit_empty|max_length[2000]',
            'tanggal_terbit' => 'required|valid_date',
            'pejabat_nama' => 'permit_empty|max_length[150]',
            'pejabat_jabatan' => 'permit_empty|max_length[100]',
        ];
        if (! $this->validateData($dataSurat, $rules)) {
            return redirect()->to(site_url('admin/permohonan-surat/' . $id))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if ($dataSurat['nomor'] === '') {
            $dataSurat['nomor'] = (new SuratModel())->nextNumber($dataSurat['tipe']);
        }
        foreach (['keperluan', 'keterangan', 'pejabat_nama', 'pejabat_jabatan'] as $key) {
            if ($dataSurat[$key] === '') {
                $dataSurat[$key] = null;
            }
        }
        $dataSurat['created_by'] = session()->get('admin_id');

        $suratModel = new SuratModel();
        if (! $suratModel->insert($dataSurat)) {
            return redirect()->to(site_url('admin/permohonan-surat/' . $id))
                ->with('error', 'Gagal membuat surat. Silakan coba lagi.');
        }
        $suratId = $suratModel->getInsertID();

        $this->model->update($id, [
            'status' => SuratRequestModel::STATUS_APPROVED,
            'warga_id' => $warga['id'],
            'surat_id' => $suratId,
            'processed_by' => session()->get('admin_id'),
        ]);

        return redirect()->to(site_url('admin/permohonan-surat/' . $id))
            ->with('success', 'Permohonan disetujui dan surat berhasil dibuat. Nomor: ' . $dataSurat['nomor']);
    }

    public function reject(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($item['status'] !== SuratRequestModel::STATUS_PENDING) {
            return redirect()->to(site_url('admin/permohonan-surat/' . $id))
                ->with('error', 'Permohonan ini sudah diproses sebelumnya.');
        }

        $catatan = trim((string) $this->request->getPost('catatan_admin'));
        $this->model->update($id, [
            'status' => SuratRequestModel::STATUS_REJECTED,
            'catatan_admin' => $catatan !== '' ? $catatan : null,
            'processed_by' => session()->get('admin_id'),
        ]);

        return redirect()->to(site_url('admin/permohonan-surat/' . $id))
            ->with('success', 'Permohonan telah ditolak.');
    }

    public function markWaSent(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->model->update($id, [
            'wa_sent_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/permohonan-surat/' . $id))
            ->with('success', 'Status pengiriman WhatsApp telah diperbarui.');
    }
}
