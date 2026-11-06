<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WargaModel;
use App\Models\SuratModel;

class Warga extends BaseController
{
    protected WargaModel $model;

    public function __construct()
    {
        $this->model = new WargaModel();
    }

    public function index()
    {
        return view('admin/warga_list');
    }

    public function datatables()
    {
        $req = $this->request;
        $draw = (int) $req->getGet('draw');
        $start = (int) $req->getGet('start');
        $length = (int) $req->getGet('length');
        $search = (string) $req->getGet('search[value]');
        $orderCol = (int) $req->getGet('order[0][column]');
        $orderDir = $req->getGet('order[0][dir]') === 'desc' ? 'DESC' : 'ASC';
        $columns = ['nik', 'nama', 'jenis_kelamin', 'rt', 'rw', 'nik', 'id'];
        $orderBy = $columns[$orderCol] ?? 'nama';

        $base = $this->model->builder();
        $filtered = $this->model->withSuratCount();
        if ($search !== '') {
            $filtered = $filtered->groupStart()
                ->like('sipedes_warga.nik', $search)
                ->orLike('sipedes_warga.nik_temp', $search)
                ->orLike('sipedes_warga.nama', $search)
                ->orLike('sipedes_warga.rt', $search)
                ->orLike('sipedes_warga.rw', $search)
                ->groupEnd();
        }

        $recordsTotal = $base->countAllResults(false);
        $recordsFiltered = $filtered->countAllResults(false);
        $data = $filtered->orderBy('sipedes_warga.' . $orderBy, $orderDir)->findAll($length > 0 ? $length : 10, $start);

        $rows = [];
        foreach ($data as $w) {
            $jk = ($w['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($w['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-');
            $nikHtml = esc($w['nik']) . (!empty($w['nik_temp']) ? ' <span class="badge badge-temp">NIK sementara</span><br><small>' . esc($w['nik_temp']) . '</small>' : '');
            $rows[] = [
                'nik' => $nikHtml,
                'nama' => '<strong>' . esc($w['nama']) . '</strong>' . (!empty($w['tanggal_lahir']) ? '<br><small>' . esc(date('d/m/Y', strtotime($w['tanggal_lahir']))) . '</small>' : ''),
                'jk' => $jk,
                'rt' => esc($w['rt'] ?? '-'),
                'rw' => esc($w['rw'] ?? '-'),
                'jumlah_surat' => (int) ($w['jumlah_surat'] ?? 0),
                'aksi' => '<a class="dt-link" href="' . site_url('admin/warga/' . $w['id']) . '">Detail</a> · <a class="dt-link" href="' . site_url('admin/warga/' . $w['id'] . '/edit') . '">Edit</a> · <a class="dt-link" href="' . site_url('admin/surat/baru') . '?warga_id=' . $w['id'] . '">+ Surat</a>',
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
        return view('admin/warga_form', ['item' => [], 'errors' => []]);
    }

    public function store()
    {
        return $this->saveItem();
    }

    public function edit(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/warga_form', ['item' => $item, 'errors' => []]);
    }

    public function update(int $id)
    {
        return $this->saveItem($id);
    }

    protected function saveItem(?int $id = null)
    {
        $data = $this->request->getPost([
            'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama',
            'pekerjaan', 'alamat', 'rt', 'rw', 'kecamatan', 'kab_kota', 'status_kawin',
            'kewarganegaraan', 'no_telepon', 'email',
        ]);

        $rules = [
            'nik' => "required|exact_length[16]|regex_match[/^[0-9]{16}$/]|numeric",
            'nama' => 'required|max_length[150]',
            'tempat_lahir' => 'permit_empty|max_length[100]',
            'tanggal_lahir' => 'permit_empty|valid_date',
            'jenis_kelamin' => 'permit_empty|in_list[L,P]',
            'agama' => 'permit_empty|max_length[50]',
            'pekerjaan' => 'permit_empty|max_length[100]',
            'alamat' => 'permit_empty|max_length[500]',
            'rt' => 'permit_empty|max_length[10]',
            'rw' => 'permit_empty|max_length[10]',
            'kecamatan' => 'permit_empty|max_length[100]',
            'kab_kota' => 'permit_empty|max_length[100]',
            'status_kawin' => 'permit_empty|max_length[30]',
            'kewarganegaraan' => 'permit_empty|max_length[20]',
            'no_telepon' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[150]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existing = $this->model->where('nik', $data['nik'])->first();
        if ($existing && (! $id || (int) $existing['id'] !== $id)) {
            return redirect()->back()->withInput()->with('error', 'NIK sudah terdaftar untuk warga lain.');
        }

        foreach ($data as $k => $v) {
            if ($v === '' || $v === null) {
                $data[$k] = null;
            }
        }
        if (empty($data['kewarganegaraan'])) {
            $data['kewarganegaraan'] = 'WNI';
        }

        if ($id) {
            $this->model->update($id, $data);
        } else {
            $this->model->insert($data);
        }
        return redirect()->to(site_url('admin/warga'))->with('success', 'Data warga disimpan.');
    }

    public function show(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $surat = (new SuratModel())->where('warga_id', $id)->orderBy('tanggal_terbit', 'DESC')->findAll();
        return view('admin/warga_detail', compact('item', 'surat'));
    }
}
