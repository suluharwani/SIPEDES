<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WargaModel;
use App\Models\SuratModel;

class Surat extends BaseController
{
    protected SuratModel $model;

    public function __construct()
    {
        $this->model = new SuratModel();
    }

    public function index()
    {
        return view('admin/surat_list', ['tipes' => SuratModel::TIPES]);
    }

    public function datatables()
    {
        $req = $this->request;
        $draw = (int) $req->getGet('draw');
        $start = (int) $req->getGet('start');
        $length = (int) $req->getGet('length');
        $search = (string) $req->getGet('search[value]');
        $tipe = (string) $req->getGet('tipe');
        $orderCol = (int) $req->getGet('order[0][column]');
        $orderDir = $req->getGet('order[0][dir]') === 'desc' ? 'DESC' : 'ASC';
        $columns = ['sipedes_surat.nomor', 'sipedes_warga.nama', 'sipedes_surat.tipe', 'sipedes_surat.tanggal_terbit', 'sipedes_surat.id'];
        $orderBy = $columns[$orderCol] ?? 'sipedes_surat.tanggal_terbit';

        $base = $this->model->builder();
        $filtered = $this->model->withWarga();
        if ($tipe && isset(SuratModel::TIPES[$tipe])) {
            $filtered = $filtered->where('sipedes_surat.tipe', $tipe);
        }
        if ($search !== '') {
            $filtered = $filtered->groupStart()
                ->like('sipedes_surat.nomor', $search)
                ->orLike('sipedes_warga.nama', $search)
                ->orLike('sipedes_warga.nik', $search)
                ->orLike('sipedes_surat.keperluan', $search)
                ->groupEnd();
        }

        $recordsTotal = $base->countAllResults(false);
        $recordsFiltered = $filtered->countAllResults(false);
        $data = $filtered->orderBy($orderBy, $orderDir)->findAll($length > 0 ? $length : 10, $start);

        $rows = [];
        foreach ($data as $s) {
            $rows[] = [
                'nomor' => esc($s['nomor']),
                'warga' => '<strong>' . esc($s['nama_warga'] ?? '-') . '</strong><br><small>' . esc($s['nik'] ?? '') . '</small>',
                'tipe' => esc(SuratModel::label($s['tipe'])),
                'tanggal' => esc(date('d/m/Y', strtotime($s['tanggal_terbit']))),
                'aksi' => '<a class="dt-link" href="' . site_url('admin/surat/' . $s['id'] . '/cetak') . '" target="_blank">Cetak</a>',
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $rows,
        ]);
    }

    public function create()
    {
        return view('admin/surat_form', [
            'tipe' => $this->request->getGet('tipe') ?? 'domisili',
            'warga' => null,
            'tipes' => SuratModel::TIPES,
            'warga_id' => $this->request->getGet('warga_id'),
        ]);
    }

    public function searchWarga()
    {
        $q = trim((string) $this->request->getGet('q'));
        if ($q === '') {
            return $this->response->setJSON(['results' => []]);
        }
        $results = (new WargaModel())
            ->groupStart()
            ->like('nik', $q)
            ->orLike('nama', $q)
            ->groupEnd()
            ->orderBy('nama', 'ASC')
            ->limit(15)
            ->findAll();
        $out = array_map(fn($w) => [
            'id' => $w['id'],
            'nik' => $w['nik'],
            'nama' => $w['nama'],
            'alamat' => $w['alamat'] ?? '',
        ], $results);
        return $this->response->setJSON(['results' => $out]);
    }

    public function findWarga()
    {
        $nik = trim((string) $this->request->getGet('nik'));
        $warga = $nik !== '' ? (new WargaModel())->findByNik($nik) : null;
        if (! $warga) {
            return $this->response->setJSON(['found' => false]);
        }
        return $this->response->setJSON(['found' => true, 'warga' => $warga]);
    }

    public function store()
    {
        $data = $this->request->getPost([
            'warga_id', 'tipe', 'nomor', 'keperluan', 'keterangan',
            'tanggal_terbit', 'pejabat_nama', 'pejabat_jabatan',
        ]);

        $rules = [
            'warga_id' => 'required|is_natural_no_zero',
            'tipe' => 'required|in_list[' . implode(',', array_keys(SuratModel::TIPES)) . ']',
            'nomor' => 'permit_empty|max_length[50]',
            'keperluan' => 'permit_empty|max_length[2000]',
            'keterangan' => 'permit_empty|max_length[2000]',
            'tanggal_terbit' => 'required|valid_date',
            'pejabat_nama' => 'permit_empty|max_length[150]',
            'pejabat_jabatan' => 'permit_empty|max_length[100]',
        ];
        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $warga = (new WargaModel())->find($data['warga_id']);
        if (! $warga) {
            return redirect()->back()->withInput()->with('error', 'Warga tidak ditemukan.');
        }

        if (empty($data['nomor'])) {
            $data['nomor'] = $this->model->nextNumber($data['tipe']);
        }
        $data['created_by'] = session()->get('admin_id');

        if ($this->model->insert($data)) {
            return redirect()->to(site_url('admin/surat'))->with('success', 'Surat berhasil dibuat. Nomor: ' . $data['nomor']);
        }
        return redirect()->back()->withInput()->with('error', 'Gagal membuat surat. Coba lagi.');
    }

    public function print(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $warga = (new WargaModel())->find($item['warga_id']);
        return view('admin/surat_print', compact('item', 'warga'));
    }
}
