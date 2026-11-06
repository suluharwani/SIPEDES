<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= esc(\App\Models\SuratModel::label($item['tipe'])) ?> — <?= esc($item['nomor']) ?></title><link rel="stylesheet" href="<?= base_url('assets/css/ci4.css') ?>"><link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>"></head>
<body class="print-body">
<div class="print-toolbar"><button onclick="window.print()">Cetak / Simpan PDF</button><a href="<?= site_url('admin/surat') ?>">← Kembali</a></div>
<article class="surat">
  <div class="surat-kop">
    <div class="surat-kop-mark" aria-hidden="true">✦</div>
    <div>
      <p class="surat-kop-type">PEMERINTAH DESA PENGANTEN</p>
      <h1><?= esc(mb_strtoupper(\App\Models\SuratModel::label($item['tipe']))) ?></h1>
      <p>Nomor: <strong><?= esc($item['nomor']) ?></strong></p>
    </div>
  </div>
  <p class="surat-intro">Yang bertanda tangan di bawah ini, Kepala Desa Penganten, Kecamatan Klambu, Kabupaten Grobogan, menerangkan bahwa:</p>
  <table class="surat-identity">
    <tr><th>Nama</th><td>: <?= esc($warga['nama'] ?? '-') ?></td></tr>
    <tr><th>NIK</th><td>: <?= esc($warga['nik'] ?? '-') ?></td></tr>
    <tr><th>Tempat / Tgl Lahir</th><td>: <?= esc($warga['tempat_lahir'] ?? '-') ?>, <?= !empty($warga['tanggal_lahir']) ? esc(date('d F Y', strtotime($warga['tanggal_lahir']))) : '-' ?></td></tr>
    <tr><th>Jenis Kelamin</th><td>: <?= esc(($warga['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($warga['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-')) ?></td></tr>
    <tr><th>Agama</th><td>: <?= esc($warga['agama'] ?? '-') ?></td></tr>
    <tr><th>Pekerjaan</th><td>: <?= esc($warga['pekerjaan'] ?? '-') ?></td></tr>
    <tr><th>Alamat</th><td>: <?= esc($warga['alamat'] ?? '-') ?><?= !empty($warga['rt']) ? ' RT ' . esc($warga['rt']) : '' ?><?= !empty($warga['rw']) ? ' RW ' . esc($warga['rw']) : '' ?>, <?= esc($warga['kecamatan'] ?? '') ?>, <?= esc($warga['kab_kota'] ?? '') ?></td></tr>
  </table>
  <p class="surat-keperluan">Surat keterangan ini dibuat untuk keperluan: <strong><?= esc($item['keperluan'] ?: '-') ?></strong>.</p>
  <?php if(!empty($item['keterangan'])): ?><p><?= esc($item['keterangan']) ?></p><?php endif ?>
  <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>
  <div class="surat-sign">
    <p>Penganten, <?= esc(date('d F Y', strtotime($item['tanggal_terbit']))) ?></p>
    <p><?= esc($item['pejabat_jabatan'] ?? 'Kepala Desa Penganten') ?>,</p>
    <div class="sign-space"></div>
    <p><strong><?= esc($item['pejabat_nama'] ?? '………………………………') ?></strong></p>
  </div>
</article>
</body></html>
