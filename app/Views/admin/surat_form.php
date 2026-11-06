<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1>Buat Surat / Dokumen</h1>
<p>Pilih tipe dokumen, lalu cari warga berdasarkan NIK atau nama. Nomor surat dibuat otomatis jika dikosongkan.</p>
<form method="post" action="<?= site_url('admin/surat') ?>" class="form-card" id="surat-form">
  <?= csrf_field() ?>

  <label>Tipe surat / dokumen *
    <select name="tipe" id="tipe-select" required>
      <?php foreach ($tipes as $key => $label): ?>
        <option value="<?= $key ?>" <?= ($tipe ?? 'domisili') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach ?>
    </select>
  </label>

  <div class="warga-search">
    <label>Cari warga berdasarkan NIK atau Nama
      <div class="search-inline">
        <input type="search" id="warga-q" placeholder="Ketik NIK atau nama…" autocomplete="off" />
        <button type="button" class="button" id="warga-btn">Cari</button>
      </div>
    </label>
    <div id="warga-results" class="warga-results" hidden></div>
    <div id="warga-selected" class="warga-selected" hidden>
      <span></span>
      <input type="hidden" name="warga_id" id="warga-id" value="<?= esc($warga_id ?? '') ?>" />
    </div>
    <?php if (!empty($warga_id)): ?>
      <script>window.__preWargaId = <?= (int) $warga_id ?>;</script>
    <?php endif ?>
  </div>

  <div class="form-grid">
    <label>Nomor surat (opsional — otomatis jika kosong)<input name="nomor" maxlength="50" placeholder="Contoh: SK-DOM/001/2026" /></label>
    <label>Tanggal terbit *<input type="date" name="tanggal_terbit" required value="<?= date('Y-m-d') ?>" /></label>
    <label>Pejabat penandatangan<input name="pejabat_nama" maxlength="150" placeholder="Nama Kades / petugas" /></label>
    <label>Jabatan pejabat<input name="pejabat_jabatan" maxlength="100" placeholder="Contoh: Kepala Desa" /></label>
  </div>
  <label>Keperluan *<textarea name="keperluan" rows="3" required placeholder="Tulis keperluan yang jelas…"></textarea></label>
  <label>Keterangan tambahan<textarea name="keterangan" rows="3" placeholder="Informasi pendukung (opsional)…"></textarea></label>

  <div class="form-actions"><button class="button" type="submit">Generate Surat</button><a href="<?= site_url('admin/surat') ?>">Batal</a></div>
</form>
<script>
(function () {
  var q = document.getElementById('warga-q');
  var btn = document.getElementById('warga-btn');
  var box = document.getElementById('warga-results');
  var sel = document.getElementById('warga-selected');
  var hid = document.getElementById('warga-id');

  function pick(w) {
    hid.value = w.id;
    sel.hidden = false;
    sel.querySelector('span').textContent = w.nama + ' — NIK ' + w.nik + (w.alamat ? ' · ' + w.alamat : '');
    box.hidden = true;
    box.innerHTML = '';
    q.value = w.nama;
  }

  function search() {
    var term = q.value.trim();
    if (term.length < 2) return;
    box.hidden = false;
    box.innerHTML = '<div class="hint">Mencari…</div>';
    fetch('<?= site_url('admin/surat/api/warga') ?>?q=' + encodeURIComponent(term))
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!data.results || !data.results.length) {
          box.innerHTML = '<div class="hint">Tidak ditemukan. <a href="<?= site_url('admin/warga/baru') ?>">Tambah warga baru</a></div>';
          return;
        }
        box.innerHTML = '';
        data.results.forEach(function (w) {
          var b = document.createElement('button');
          b.type = 'button';
          b.className = 'warga-option';
          b.textContent = w.nama + ' — NIK ' + w.nik;
          b.addEventListener('click', function () { pick(w); });
          box.appendChild(b);
        });
      })
      .catch(function () { box.innerHTML = '<div class="hint">Gagal mencari. Coba lagi.</div>'; });
  }

  btn.addEventListener('click', search);
  q.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); search(); } });

  document.getElementById('surat-form').addEventListener('submit', function (e) {
    if (!hid.value) {
      e.preventDefault();
      alert('Pilih warga terlebih dahulu (cari berdasarkan NIK/nama lalu klik hasil).');
      q.focus();
    }
  });

  // Pre-select when coming from warga detail
  if (window.__preWargaId) {
    fetch('<?= site_url('admin/surat/api/warga') ?>?q=' + window.__preWargaId)
      .then(function (r) { return r.json(); })
      .then(function (data) {
        var w = (data.results || []).find(function (x) { return x.id == window.__preWargaId; });
        if (w) pick(w);
      });
  }
})();
</script>
<?= $this->endSection() ?>
