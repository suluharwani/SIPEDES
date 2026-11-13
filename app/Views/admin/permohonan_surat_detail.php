<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="heading-row">
  <h1>Detail Permohonan Surat</h1>
  <a href="<?= site_url('admin/permohonan-surat') ?>">&larr; Kembali ke daftar</a>
</div>

<?php
  $status = $item['status'];
  $statusLabel = \App\Models\SuratRequestModel::statusLabel($status);
?>
<p>Status: <span class="badge-status badge-<?= esc($status) ?>"><?= esc($statusLabel) ?></span></p>

<div class="panel" style="margin-bottom:16px">
  <div class="panel-head"><h2>Data Permohonan</h2></div>
  <table class="detail-table">
    <tr><th>Kode pelacakan</th><td><strong><code><?= esc($item['tracking_code'] ?? '-') ?></code></strong></td></tr>
    <tr><th>Diajukan</th><td><?= esc(date('d F Y H:i', strtotime($item['created_at']))) ?></td></tr>
    <tr><th>Nama pemohon</th><td><?= esc($item['nama']) ?></td></tr>
    <tr><th>NIK</th><td><?= esc($item['nik']) ?></td></tr>
    <tr><th>No. WhatsApp</th><td>
      <?= esc($item['no_whatsapp']) ?>
      &nbsp; <a class="dt-link" href="<?= esc(\App\Models\SuratRequestModel::waLink($item['no_whatsapp'])) ?>" target="_blank" rel="noopener">Buka WhatsApp</a>
    </td></tr>
    <tr><th>Jenis surat</th><td><?= esc(\App\Models\SuratModel::label($item['tipe_surat'])) ?></td></tr>
    <tr><th>Keperluan</th><td><?= nl2br(esc($item['keperluan'] ?: '-')) ?></td></tr>
    <tr><th>Catatan admin</th><td><?= nl2br(esc($item['catatan_admin'] ?: '-')) ?></td></tr>
    <?php if (! empty($item['wa_sent_at'])): ?>
      <tr><th>WA dikirim</th><td><?= esc(date('d F Y H:i', strtotime($item['wa_sent_at']))) ?></td></tr>
    <?php endif; ?>
  </table>
</div>

<div class="panel" style="margin-bottom:16px">
  <div class="panel-head"><h2>Pencocokan Data Warga (berdasarkan NIK)</h2></div>
  <?php $match = $linkedWarga ?: $warga; ?>
  <?php if ($match): ?>
    <p>Ditemukan warga dengan NIK yang sama:</p>
    <table class="detail-table">
      <tr><th>Nama</th><td><?= esc($match['nama']) ?></td></tr>
      <tr><th>NIK</th><td><?= esc($match['nik']) ?></td></tr>
      <tr><th>Alamat</th><td><?= esc($match['alamat'] ?? '-') ?><?= !empty($match['rt']) ? ' RT '.esc($match['rt']) : '' ?><?= !empty($match['rw']) ? ' RW '.esc($match['rw']) : '' ?></td></tr>
      <tr><th>Aksi</th><td>
        <a class="dt-link" href="<?= site_url('admin/warga/' . $match['id']) ?>">Lihat detail warga</a>
      </td></tr>
    </table>
  <?php else: ?>
    <p class="hint">Tidak ditemukan warga dengan NIK <strong><?= esc($item['nik']) ?></strong>. Anda dapat <a href="<?= site_url('admin/warga/baru') ?>">menambah data warga</a> terlebih dahulu bila perlu, lalu kembali ke halaman ini.</p>
  <?php endif; ?>
</div>

<?php if ($surat): ?>
<div class="panel" style="margin-bottom:16px">
  <div class="panel-head"><h2>Surat Terkait</h2></div>
  <p>Permohonan ini telah disetujui dan dibuatkan surat:</p>
  <table class="detail-table">
    <tr><th>Nomor</th><td><?= esc($surat['nomor']) ?></td></tr>
    <tr><th>Tipe</th><td><?= esc(\App\Models\SuratModel::label($surat['tipe'])) ?></td></tr>
    <tr><th>Tanggal terbit</th><td><?= esc(date('d/m/Y', strtotime($surat['tanggal_terbit']))) ?></td></tr>
    <tr><th>Aksi</th><td><a class="button" href="<?= site_url('admin/surat/' . $surat['id'] . '/cetak') ?>" target="_blank">Cetak Surat</a></td></tr>
  </table>
</div>
<?php endif; ?>

<div class="panel" style="margin-bottom:16px">
  <div class="panel-head"><h2>Hubungi Pemohon via WhatsApp</h2></div>
  <?php
    $waNumber = $item['no_whatsapp'];
    $tipeLabel = \App\Models\SuratModel::label($item['tipe_surat']);
    if ($status === \App\Models\SuratRequestModel::STATUS_APPROVED && $surat) {
        $tgl = date('d/m/Y', strtotime($surat['tanggal_terbit']));
        $waMessage = "Halo {$item['nama']}, permohonan {$tipeLabel} Anda (NIK {$item['nik']}) telah disetujui.\n\nNomor surat: {$surat['nomor']}\nTanggal terbit: {$tgl}\n\nSilakan datang ke kantor Desa Penganten dengan membawa dokumen pendukung yang diperlukan. Terima kasih.\n- Pemerintah Desa Penganten";
    } elseif ($status === \App\Models\SuratRequestModel::STATUS_REJECTED) {
        $catatan = trim((string) ($item['catatan_admin'] ?? ''));
        $waMessage = "Halo {$item['nama']}, mohon maaf permohonan {$tipeLabel} Anda (NIK {$item['nik']}) belum dapat diproses saat ini.";
        if ($catatan !== '') {
            $waMessage .= "\n\nCatatan: {$catatan}";
        }
        $waMessage .= "\n\nSilakan hubungi kantor Desa Penganten untuk informasi lebih lanjut. Terima kasih.";
    } else {
        $waMessage = "Halo {$item['nama']}, permohonan {$tipeLabel} Anda (NIK {$item['nik']}) telah kami terima dan sedang dalam proses verifikasi oleh petugas Desa Penganten. Kami akan menginformasikan tindak lanjutnya. Terima kasih.";
    }
    $waLink = \App\Models\SuratRequestModel::waLink($waNumber, $waMessage);
  ?>
  <p>Nomor WhatsApp: <strong><?= esc($waNumber) ?></strong>
    <?php if (! empty($item['wa_sent_at'])): ?>
      <br><small>Terakhir ditandai terkirim: <?= esc(date('d F Y H:i', strtotime($item['wa_sent_at']))) ?></small>
    <?php endif; ?>
  </p>
  <div class="wa-actions">
    <a class="button button-wa" href="<?= esc($waLink) ?>" target="_blank" rel="noopener">Kirim via WhatsApp</a>
    <form method="post" action="<?= site_url('admin/permohonan-surat/' . $item['id'] . '/mark-wa-sent') ?>" style="margin:0">
      <?= csrf_field() ?>
      <button class="button button-outline" type="submit">Tandai sudah dikirim</button>
    </form>
  </div>
  <p class="hint" style="margin-top:10px">Tombol "Kirim via WhatsApp" membuka WhatsApp (web/aplikasi) dengan pesan yang sudah disiapkan. Setelah mengirim, klik "Tandai sudah dikirim" untuk mencatat status.</p>
</div>

<?php if ($status === \App\Models\SuratRequestModel::STATUS_PENDING): ?>
  <div class="panel" style="margin-bottom:16px">
    <div class="panel-head"><h2>Tindak Lanjut</h2></div>
    <p>Setujui permohonan untuk membuat surat resmi (otomatis masuk ke daftar surat), atau tolak dengan catatan. Pastikan data warga sudah sesuai.</p>

    <form method="post" action="<?= site_url('admin/permohonan-surat/' . $item['id'] . '/approve') ?>" class="form-card" style="margin-bottom:16px">
      <?= csrf_field() ?>
      <h3>Setujui &amp; Buat Surat</h3>
      <input type="hidden" name="warga_id" value="<?= esc($match['id'] ?? '') ?>">
      <?php if (! $match): ?>
        <p class="notice">Warga dengan NIK ini belum terdaftar. Jika disetujui, data warga dasar (NIK &amp; nama) akan dibuat otomatis dari data permohonan dan dikaitkan ke surat. Anda dapat melengkapi data warga setelahnya.</p>
      <?php else: ?>
        <p>Surat akan dikaitkan ke: <strong><?= esc($match['nama']) ?></strong> (NIK <?= esc($match['nik']) ?>).</p>
      <?php endif; ?>
      <div class="form-grid">
        <label>Jenis surat
          <select name="tipe">
            <?php foreach ($tipes as $key => $label): ?>
              <option value="<?= esc($key) ?>" <?= $item['tipe_surat'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Nomor surat (opsional, otomatis jika kosong)
          <input name="nomor" maxlength="50" placeholder="Kosongkan untuk nomor otomatis">
        </label>
        <label>Tanggal terbit
          <input type="date" name="tanggal_terbit" value="<?= date('Y-m-d') ?>" required>
        </label>
        <label>Pejabat penandatangan
          <input name="pejabat_nama" maxlength="150" placeholder="Nama pejabat" value="<?= esc(old('pejabat_nama') ?? (session()->get('admin_name') ?? '')) ?>">
        </label>
        <label>Jabatan pejabat
          <input name="pejabat_jabatan" maxlength="100" placeholder="Contoh: Kepala Desa">
        </label>
      </div>
      <label>Keperluan
        <textarea name="keperluan" rows="3"><?= esc($item['keperluan'] ?? '') ?></textarea>
      </label>
      <label>Keterangan tambahan
        <textarea name="keterangan" rows="2"></textarea>
      </label>
      <div class="form-actions">
        <button class="button" type="submit">Setujui &amp; Buat Surat</button>
      </div>
    </form>

    <form method="post" action="<?= site_url('admin/permohonan-surat/' . $item['id'] . '/reject') ?>" class="form-card">
      <?= csrf_field() ?>
      <h3>Tolak Permohonan</h3>
      <label>Catatan untuk pemohon / arsip (opsional)
        <textarea name="catatan_admin" rows="3" placeholder="Alasan penolakan atau informasi yang perlu dilengkapi..."><?= esc($item['catatan_admin'] ?? '') ?></textarea>
      </label>
      <div class="form-actions">
        <button class="button button-outline" type="submit" style="border-color:#a33328;color:#a33328">Tolak Permohonan</button>
      </div>
    </form>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
