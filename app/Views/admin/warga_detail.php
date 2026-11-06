<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="heading-row"><h1><?= esc($item['nama']) ?></h1><div><a href="<?= site_url('admin/warga/' . $item['id'] . '/edit') ?>">Edit</a> · <a href="<?= site_url('admin/surat/baru') ?>?warga_id=<?= $item['id'] ?>">+ Buat Surat</a></div></div>
<table class="detail-table">
  <tr><th>NIK</th><td><?= esc($item['nik']) ?></td></tr>
  <tr><th>Tempat / Tanggal Lahir</th><td><?= esc($item['tempat_lahir'] ?? '-') ?>, <?= !empty($item['tanggal_lahir']) ? esc(date('d F Y', strtotime($item['tanggal_lahir']))) : '-' ?></td></tr>
  <tr><th>Jenis Kelamin</th><td><?= esc($item['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($item['jenis_kelamin'] === 'P' ? 'Perempuan' : '-')) ?></td></tr>
  <tr><th>Agama / Pekerjaan</th><td><?= esc($item['agama'] ?? '-') ?> / <?= esc($item['pekerjaan'] ?? '-') ?></td></tr>
  <tr><th>Alamat</th><td><?= esc($item['alamat'] ?? '-') ?><?= !empty($item['rt']) ? ' RT ' . esc($item['rt']) : '' ?><?= !empty($item['rw']) ? ' RW ' . esc($item['rw']) : '' ?></td></tr>
  <tr><th>Kecamatan / Kab-Kota</th><td><?= esc($item['kecamatan'] ?? '-') ?> / <?= esc($item['kab_kota'] ?? '-') ?></td></tr>
</table>
<h2>Riwayat Surat (<?= count($surat) ?>)</h2>
<?php if ($surat): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Nomor</th><th>Tipe</th><th>Keperluan</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($surat as $s): ?>
      <tr>
        <td><?= esc($s['nomor']) ?></td>
        <td><?= esc(\App\Models\SuratModel::label($s['tipe'])) ?></td>
        <td><?= esc(mb_substr($s['keperluan'] ?? '-', 0, 80)) ?><?= strlen($s['keperluan'] ?? '') > 80 ? '…' : '' ?></td>
        <td><?= esc(date('d/m/Y', strtotime($s['tanggal_terbit']))) ?></td>
        <td><a href="<?= site_url('admin/surat/' . $s['id'] . '/cetak') ?>" target="_blank">Cetak</a></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table></div>
<?php else: ?>
  <p>Belum ada surat untuk warga ini.</p>
<?php endif ?>
<?= $this->endSection() ?>
