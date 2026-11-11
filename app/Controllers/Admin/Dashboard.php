<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;
use App\Models\PostModel;
use App\Models\MediaModel;
use App\Models\WargaModel;
use App\Models\SuratModel;
use App\Models\SuratRequestModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $warga = new WargaModel();
        $totalWarga = $warga->countAll();
        $laki = $warga->where('jenis_kelamin', 'L')->countAllResults();
        $perempuan = $warga->where('jenis_kelamin', 'P')->countAllResults();
        $totalSurat = (new SuratModel())->countAll();
        $suratBulanIni = (new SuratModel())->where('YEAR(tanggal_terbit)', date('Y'))->where('MONTH(tanggal_terbit)', date('m'))->countAllResults();
        $suratPerTipe = (new SuratModel())->select('tipe, COUNT(*) AS total')->groupBy('tipe')->orderBy('total', 'DESC')->findAll();
        $wargaPerRw = $warga->select('rw, COUNT(*) AS total')->where('rw IS NOT NULL')->groupBy('rw')->orderBy('rw', 'ASC')->findAll(15);
        $suratPerBulan = (new SuratModel())->select("DATE_FORMAT(tanggal_terbit, '%Y-%m') AS m, COUNT(*) AS total")->where('tanggal_terbit >=', date('Y-m-01', strtotime('-5 months')))->groupBy('m')->orderBy('m', 'ASC')->findAll();
        $suratTerbaru = (new SuratModel())->withWarga()->orderBy('sipedes_surat.created_at', 'DESC')->findAll(5);
        $wargaTerbaru = (new WargaModel())->orderBy('created_at', 'DESC')->findAll(5);

        $rtCount = $warga->select('COUNT(DISTINCT rt) AS c')->first()['c'] ?? 0;
        $rwCount = $warga->select('COUNT(DISTINCT rw) AS c')->first()['c'] ?? 0;

        $requestModel = new SuratRequestModel();
        $permohonanPending = $requestModel->where('status', SuratRequestModel::STATUS_PENDING)->countAllResults();
        $permohonanTerbaru = (new SuratRequestModel())->orderBy('created_at', 'DESC')->findAll(5);

        return view('admin/dashboard', [
            'totalWarga' => $totalWarga,
            'laki' => $laki,
            'perempuan' => $perempuan,
            'totalSurat' => $totalSurat,
            'suratBulanIni' => $suratBulanIni,
            'suratPerTipe' => $suratPerTipe,
            'wargaPerRw' => $wargaPerRw,
            'suratPerBulan' => $suratPerBulan,
            'suratTerbaru' => $suratTerbaru,
            'wargaTerbaru' => $wargaTerbaru,
            'permohonanPending' => $permohonanPending,
            'permohonanTerbaru' => $permohonanTerbaru,
            'rtCount' => $rtCount,
            'rwCount' => $rwCount,
            'counts' => [
                'Halaman' => (new PageModel())->countAll(),
                'Berita' => (new PostModel())->countAll(),
                'Media' => (new MediaModel())->countAll(),
            ],
        ]);
    }
}
