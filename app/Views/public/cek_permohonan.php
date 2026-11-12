<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="page-heading">
  <div class="container">
    <div class="eyebrow"><span class="eyebrow-line"></span> LAYANAN ONLINE</div>
    <h1>Cek Status Permohonan</h1>
    <p>Masukkan kode pelacakan yang Anda terima setelah mengirim permohonan surat untuk melihat status pengajuan.</p>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="track-form-card">
      <form method="get" action="<?= site_url('cek-permohonan') ?>" class="track-form">
        <label for="kode">Kode pelacakan
          <input id="kode" type="text" name="kode" required maxlength="20" value="<?= esc($kode ?? '') ?>" placeholder="Contoh: SR-AB12CD34" autocomplete="off">
        </label>
        <button type="submit" class="button button-primary">Cek status</button>
      </form>
      <?php if (! empty($kode) && ! empty($notFound)): ?>
        <div class="notice error public-notice" role="alert">Kode pelacakan <strong><?= esc($kode) ?></strong> tidak ditemukan. Pastikan kode yang Anda masukkan sudah benar (huruf besar/kecil tidak berpengaruh).</div>
      <?php endif; ?>
      <p class="hint track-help">Belum punya kode? Ajukan permohonan surat melalui <a href="<?= site_url('halaman/layanan') ?>#permintaan-surat">form permohonan online</a>. Kode pelacakan akan ditampilkan setelah permohonan berhasil dikirim.</p>
    </div>

    <?php if (! empty($item)): ?>
      <?php
        $status = $item['status'];
        $statusLabel = \App\Models\SuratRequestModel::statusLabel($status);
        $statusNote = [
          'pending'  => 'Permohonan Anda telah diterima dan sedang menunggu verifikasi petugas desa.',
          'approved' => 'Permohonan Anda telah disetujui dan surat telah diterbitkan. Silakan ikuti informasi tindak lanjut dari petugas desa.',
          'rejected' => 'Permohonan Anda belum dapat diproses. Lihat catatan di bawah atau hubungi petugas desa untuk informasi lebih lanjut.',
        ];
      ?>
      <div class="track-result">
        <div class="track-result-head">
          <div>
            <span class="quick-access-kicker">HASIL PELACAKAN</span>
            <h2>Status: <span class="badge-status badge-<?= esc($status) ?>"><?= esc($statusLabel) ?></span></h2>
            <p><?= esc($statusNote[$status] ?? '') ?></p>
          </div>
          <div class="track-code-display">
            <small>Kode pelacakan</small>
            <?php $tCode = (string) ($item['tracking_code'] ?? $kode); $tUrl = site_url('cek-permohonan') . '?kode=' . rawurlencode($tCode); ?>
            <strong><?= esc($tCode) ?></strong>
            <div class="tracking-qr tracking-qr-inline" data-tracking-url="<?= esc($tUrl, 'attr') ?>" data-tracking-code="<?= esc($tCode, 'attr') ?>">
              <div class="tracking-qr-canvas" aria-label="QR kode pelacakan"></div>
              <button type="button" class="button button-outline tracking-qr-download">Unduh QR Code</button>
            </div>
          </div>
        </div>

        <table class="detail-table">
          <tr><th>Nama pemohon</th><td><?= esc($item['nama']) ?></td></tr>
          <tr><th>NIK</th><td><?= esc(\App\Models\SuratRequestModel::maskNik($item['nik'] ?? '')) ?></td></tr>
          <tr><th>No. WhatsApp</th><td><?= esc(\App\Models\SuratRequestModel::maskWhatsapp($item['no_whatsapp'] ?? '')) ?></td></tr>
          <tr><th>Jenis surat</th><td><?= esc(\App\Models\SuratModel::label($item['tipe_surat'])) ?></td></tr>
          <tr><th>Tanggal pengajuan</th><td><?= esc(date('d F Y H:i', strtotime($item['created_at']))) ?></td></tr>
          <tr><th>Keperluan</th><td><?= nl2br(esc($item['keperluan'] ?: '-')) ?></td></tr>
          <?php if ($status === \App\Models\SuratRequestModel::STATUS_REJECTED && ! empty($item['catatan_admin'])): ?>
            <tr><th>Catatan</th><td><?= nl2br(esc($item['catatan_admin'])) ?></td></tr>
          <?php endif; ?>
          <?php if ($status === \App\Models\SuratRequestModel::STATUS_APPROVED && ! empty($surat)): ?>
            <tr><th>Nomor surat</th><td><?= esc($surat['nomor']) ?></td></tr>
            <tr><th>Tanggal terbit</th><td><?= esc(date('d F Y', strtotime($surat['tanggal_terbit']))) ?></td></tr>
          <?php endif; ?>
          <tr><th>Pembaruan terakhir</th><td><?= esc(date('d F Y H:i', strtotime($item['updated_at'] ?? $item['created_at']))) ?></td></tr>
        </table>

        <p class="track-footnote">Informasi kontak sebagian disamarkan untuk menjaga privasi. Jika ada pertanyaan, silakan hubungi kantor Desa Penganten dengan menyebutkan kode pelacakan Anda.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
