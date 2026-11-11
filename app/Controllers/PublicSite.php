<?php

namespace App\Controllers;

use App\Models\PageModel;
use App\Models\PostModel;
use App\Models\SuratModel;
use App\Models\SuratRequestModel;

class PublicSite extends BaseController
{
    public function home()
    {
        return view('public/home', [
            'pages' => (new PageModel())->where('status', 'published')->findAll(),
            'posts' => (new PostModel())->where('status', 'published')->orderBy('published_at', 'DESC')->findAll(3),
            'suratTipes' => SuratModel::TIPES,
        ]);
    }

    private function suratRequestRedirectTarget(): string
    {
        $returnTo = (string) $this->request->getPost('return_to');
        if ($returnTo === 'layanan') {
            return site_url('halaman/layanan') . '#permintaan-surat';
        }
        if ($returnTo === 'home') {
            return site_url('/') . '#permintaan-surat';
        }
        return site_url('halaman/layanan') . '#permintaan-surat';
    }

    public function submitSuratRequest()
    {
        $target = $this->suratRequestRedirectTarget();
        $lastSubmit = session()->get('last_surat_request_at');
        if ($lastSubmit && (time() - (int) $lastSubmit) < 60) {
            return redirect()->to($target)
                ->withInput()
                ->with('surat_error', 'Mohon tunggu sebentar sebelum mengirim permohonan lagi.');
        }

        $waRaw = (string) $this->request->getPost('no_whatsapp');
        $waNormalized = SuratRequestModel::normalizeWhatsapp($waRaw);

        $data = [
            'nama' => trim((string) $this->request->getPost('nama')),
            'nik' => trim((string) $this->request->getPost('nik')),
            'no_whatsapp' => $waNormalized !== '' ? $waNormalized : trim($waRaw),
            'tipe_surat' => (string) $this->request->getPost('tipe_surat'),
            'keperluan' => trim((string) $this->request->getPost('keperluan')),
            'status' => SuratRequestModel::STATUS_PENDING,
        ];

        $model = new SuratRequestModel();
        $rules = $model->getValidationRules();
        $messages = $model->getValidationMessages();
        $rules['tipe_surat'] = 'required|in_list[' . implode(',', array_keys(SuratModel::TIPES)) . ']';
        $rules['no_whatsapp'] = 'required|min_length[10]|max_length[15]|regex_match[/^62[0-9]{8,13}$/]';
        $messages['no_whatsapp']['regex_match'] = 'Nomor WhatsApp harus aktif dan diawali 08/62 (contoh: 081234567890).';
        $messages['tipe_surat'] = ['required' => 'Jenis surat wajib dipilih.', 'in_list' => 'Jenis surat tidak valid.'];

        if (! $this->validateData($data, $rules, $messages)) {
            return redirect()->to($target)
                ->withInput()
                ->with('surat_errors', $this->validator->getErrors());
        }

        $data['tracking_code'] = $model->generateTrackingCode();

        if (! $model->insert($data)) {
            return redirect()->to($target)
                ->withInput()
                ->with('surat_error', 'Permohonan gagal dikirim. Silakan periksa data dan coba lagi.');
        }

        session()->set('last_surat_request_at', time());

        return redirect()->to($target)
            ->with('surat_success', 'Permohonan surat berhasil dikirim. Simpan kode pelacakan Anda untuk memeriksa status pengajuan.')
            ->with('surat_tracking_code', $data['tracking_code']);
    }

    public function page(string $slug)
    {
        $page = (new PageModel())->where(['slug' => $slug, 'status' => 'published'])->first();
        if (! $page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('public/page', [
            'page' => $page,
            'suratTipes' => SuratModel::TIPES,
        ]);
    }

    public function posts()
    {
        $model = new PostModel();
        return view('public/posts', [
            'posts' => $model->where('status', 'published')->orderBy('published_at', 'DESC')->paginate(9),
            'pager' => $model->pager,
        ]);
    }

    public function post(string $slug)
    {
        $post = (new PostModel())->where(['slug' => $slug, 'status' => 'published'])->first();
        if (! $post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('public/post', ['post' => $post]);
    }

    public function cekPermohonan()
    {
        $code = strtoupper(trim((string) $this->request->getGet('kode')));
        $item = null;
        $notFound = false;

        if ($code !== '') {
            $item = (new SuratRequestModel())->findByTrackingCode($code);
            if (! $item) {
                $notFound = true;
            }
        }

        $surat = null;
        if ($item && ! empty($item['surat_id'])) {
            $surat = (new SuratModel())->find($item['surat_id']);
        }

        return view('public/cek_permohonan', [
            'title' => 'Cek Status Permohonan Surat — SIPEDES',
            'kode' => $code,
            'item' => $item,
            'notFound' => $notFound,
            'surat' => $surat,
        ]);
    }
}

