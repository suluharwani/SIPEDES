<section class="surat-request section-pad" id="permintaan-surat">
  <div class="container">
    <div class="surat-request-grid">
      <div class="surat-request-copy">
        <div class="eyebrow"><span class="eyebrow-line"></span> LAYANAN ONLINE</div>
        <h2>Permintaan surat,<br><em>lebih mudah.</em></h2>
        <p>Isi formulir ini untuk mengajukan permohonan surat. Petugas desa akan memverifikasi data Anda lalu menghubungi melalui WhatsApp terkait konfirmasi dan tindak lanjut.</p>
        <ul class="surat-request-notes">
          <li>Pastikan <strong>NIK 16 digit</strong> dan nomor WhatsApp aktif.</li>
          <li>Nomor WhatsApp digunakan untuk keperluan verifikasi dan informasi permohonan.</li>
          <li>Setelah mengirim, Anda akan menerima <strong>kode pelacakan</strong> untuk cek status permohonan.</li>
          <li>Sudah mengajukan? <a href="<?= site_url('cek-permohonan') ?>">Cek status permohonan di sini</a>.</li>
        </ul>
      </div>
      <div class="surat-request-form-wrap">
        <?php if (session('surat_success')): ?>
          <div class="notice success public-notice" role="status">
            <p><?= esc(session('surat_success')) ?></p>
            <?php if (session('surat_tracking_code')): ?>
              <?php $trackingCode = (string) session('surat_tracking_code'); ?>
              <?php $trackingUrl = site_url('cek-permohonan') . '?kode=' . rawurlencode($trackingCode); ?>
              <p class="tracking-code-label">Kode pelacakan Anda:</p>
              <div class="tracking-code-box"><?= esc($trackingCode) ?></div>
              <div class="tracking-qr" data-tracking-url="<?= esc($trackingUrl, 'attr') ?>" data-tracking-code="<?= esc($trackingCode, 'attr') ?>">
                <div class="tracking-qr-canvas" aria-label="QR kode pelacakan"></div>
                <button type="button" class="button button-outline tracking-qr-download">Unduh QR Code</button>
              </div>
              <p class="hint">Gunakan kode ini atau pindai QR di halaman <a href="<?= site_url('cek-permohonan') ?>">Cek Status Permohonan</a> untuk melacak pengajuan. Simpan kode/QR ini dengan baik.</p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if (session('surat_error')): ?>
          <div class="notice error public-notice" role="alert"><?= esc(session('surat_error')) ?></div>
        <?php endif; ?>
        <?php $suratErrors = session('surat_errors') ?? []; if (! empty($suratErrors)): ?>
          <div class="notice error public-notice" role="alert">
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
              <?php foreach ($suratErrors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <form method="post" action="<?= site_url('permintaan-surat') ?>" class="surat-request-form">
          <?= csrf_field() ?>
          <input type="hidden" name="return_to" value="<?= esc($returnTo ?? 'layanan') ?>">
          <label for="req-nama">Nama lengkap <span aria-hidden="true">*</span>
            <input id="req-nama" type="text" name="nama" required minlength="3" maxlength="150" value="<?= esc(old('nama')) ?>" placeholder="Sesuai KTP" autocomplete="name">
          </label>
          <label for="req-nik">NIK <span aria-hidden="true">*</span>
            <input id="req-nik" type="text" name="nik" required inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" value="<?= esc(old('nik')) ?>" placeholder="16 digit NIK" autocomplete="off">
          </label>
          <label for="req-tipe">Jenis surat <span aria-hidden="true">*</span>
            <select id="req-tipe" name="tipe_surat" required>
              <option value="" disabled <?= old('tipe_surat') ? '' : 'selected' ?>>Pilih jenis surat</option>
              <?php foreach (($suratTipes ?? \App\Models\SuratModel::TIPES) as $key => $label): ?>
                <option value="<?= esc($key) ?>" <?= old('tipe_surat') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label for="req-wa">Nomor WhatsApp <span aria-hidden="true">*</span>
            <input id="req-wa" type="tel" name="no_whatsapp" required maxlength="20" value="<?= esc(old('no_whatsapp')) ?>" placeholder="Contoh: 081234567890" autocomplete="tel">
            <small>Nomor aktif untuk dihubungi petugas (08… atau 62…).</small>
          </label>
          <label for="req-keperluan">Keperluan (opsional)
            <textarea id="req-keperluan" name="keperluan" rows="3" maxlength="2000" placeholder="Contoh: keperluan administrasi, pengantar, dll."><?= esc(old('keperluan')) ?></textarea>
          </label>
          <button type="submit" class="button button-primary">Kirim permohonan</button>
        </form>
      </div>
    </div>
  </div>
</section>