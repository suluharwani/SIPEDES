<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="dash-head">
  <div>
    <h1>Dashboard <small>— Desa Penganten</small></h1>
    <p>Selamat datang, <strong><?= esc(session('admin_name')) ?></strong>. Ringkasan data masyarakat &amp; layanan administrasi.</p>
  </div>
  <div class="dash-actions">
    <a class="button" href="<?= site_url('admin/surat/baru') ?>">+ Buat Surat</a>
    <a class="button button-outline" href="<?= site_url('admin/warga/baru') ?>">+ Tambah Warga</a>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi kpi-green">
    <div class="kpi-icon">👥</div>
    <div><strong><?= number_format($totalWarga) ?></strong><span>Total Warga</span></div>
  </div>
  <div class="kpi kpi-blue">
    <div class="kpi-icon">♂</div>
    <div><strong><?= number_format($laki) ?></strong><span>Laki-laki</span></div>
  </div>
  <div class="kpi kpi-rose">
    <div class="kpi-icon">♀</div>
    <div><strong><?= number_format($perempuan) ?></strong><span>Perempuan</span></div>
  </div>
  <div class="kpi kpi-amber">
    <div class="kpi-icon">📄</div>
    <div><strong><?= number_format($totalSurat) ?></strong><span>Total Surat</span></div>
  </div>
  <div class="kpi kpi-teal">
    <div class="kpi-icon">✉️</div>
    <div><strong><?= number_format($suratBulanIni) ?></strong><span>Surat Bulan Ini</span></div>
  </div>
  <div class="kpi kpi-indigo">
    <div class="kpi-icon">🏘️</div>
    <div><strong><?= esc($rwCount) ?> RW · <?= esc($rtCount) ?> RT</strong><span>Wilayah</span></div>
  </div>
  <div class="kpi kpi-amber">
    <div class="kpi-icon">📝</div>
    <div><strong><?= number_format($permohonanPending ?? 0) ?></strong><span>Permohonan Menunggu</span></div>
  </div>
</div>

<div class="chart-grid">
  <div class="panel span-2">
    <div class="panel-head"><h2>Surat per Bulan (6 bulan terakhir)</h2></div>
    <canvas id="chartSuratBulan" height="140"></canvas>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Komposisi Warga</h2></div>
    <canvas id="chartGender" height="180"></canvas>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Warga per RW</h2></div>
    <canvas id="chartRw" height="180"></canvas>
  </div>
  <div class="panel span-2">
    <div class="panel-head"><h2>Surat per Tipe</h2></div>
    <canvas id="chartTipe" height="140"></canvas>
  </div>
</div>

<div class="two-col">
  <div class="panel">
    <div class="panel-head"><h2>Surat Terakhir</h2><a href="<?= site_url('admin/surat') ?>">Lihat semua →</a></div>
    <?php if ($suratTerbaru): ?>
      <ul class="mini-list">
      <?php foreach ($suratTerbaru as $s): ?>
        <li>
          <div><strong><?= esc($s['nomor']) ?></strong><small><?= esc(\App\Models\SuratModel::label($s['tipe'])) ?> · <?= esc($s['nama_warga'] ?? '-') ?></small></div>
          <span class="mini-date"><?= esc(date('d/m/Y', strtotime($s['tanggal_terbit']))) ?></span>
        </li>
      <?php endforeach ?>
      </ul>
    <?php else: ?>
      <p class="hint">Belum ada surat yang dibuat.</p>
    <?php endif ?>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Warga Terbaru</h2><a href="<?= site_url('admin/warga') ?>">Lihat semua →</a></div>
    <?php if ($wargaTerbaru): ?>
      <ul class="mini-list">
      <?php foreach ($wargaTerbaru as $w): ?>
        <li>
          <div><strong><?= esc($w['nama']) ?></strong><small>NIK <?= esc($w['nik']) ?> · RW <?= esc($w['rw'] ?? '-') ?></small></div>
          <a class="dt-link" href="<?= site_url('admin/warga/' . $w['id']) ?>">Detail</a>
        </li>
      <?php endforeach ?>
      </ul>
    <?php else: ?>
      <p class="hint">Belum ada data warga.</p>
    <?php endif ?>
  </div>
</div>

<div class="two-col" style="margin-top:20px">
  <div class="panel">
    <div class="panel-head"><h2>Permohonan Surat Terbaru</h2><a href="<?= site_url('admin/permohonan-surat') ?>">Lihat semua →</a></div>
    <?php if (! empty($permohonanTerbaru)): ?>
      <ul class="mini-list">
      <?php foreach ($permohonanTerbaru as $p): ?>
        <li>
          <div>
            <strong><?= esc($p['nama']) ?></strong>
            <small><?= esc(\App\Models\SuratModel::label($p['tipe_surat'])) ?> · <?= esc(\App\Models\SuratRequestModel::statusLabel($p['status'])) ?></small>
          </div>
          <a class="dt-link" href="<?= site_url('admin/permohonan-surat/' . $p['id']) ?>">Tinjau</a>
        </li>
      <?php endforeach ?>
      </ul>
    <?php else: ?>
      <p class="hint">Belum ada permohonan surat online.</p>
    <?php endif ?>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Tindak Lanjut Cepat</h2></div>
    <p class="hint">Permohonan menunggu verifikasi: <strong><?= number_format($permohonanPending ?? 0) ?></strong></p>
    <p><a class="button" href="<?= site_url('admin/permohonan-surat') ?>">Buka Permohonan Surat</a></p>
  </div>
</div>

<div class="quick-grid">
  <a class="quick-card" href="<?= site_url('admin/permohonan-surat') ?>"><strong>Permohonan Online</strong><span>Tinjau, setujui, dan kirim WhatsApp</span></a>
  <a class="quick-card" href="<?= site_url('admin/warga') ?>"><strong>Data Warga</strong><span>Kelola basis data masyarakat</span></a>
  <a class="quick-card" href="<?= site_url('admin/surat') ?>"><strong>Generate Surat</strong><span>Buat dokumen perizinan warga</span></a>
  <a class="quick-card" href="<?= site_url('admin/halaman') ?>"><strong>Konten Halaman</strong><span><?= esc($counts['Halaman']) ?> halaman terdaftar</span></a>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
Chart.defaults.font.family = "system-ui, sans-serif";
var green = "#123f35", leaf = "#83a86b", amber = "#d0b36c", blue = "#4a7fb5", rose = "#c26a7a";

(function () {
  var el = document.getElementById('chartSuratBulan');
  if (!el) return;
  var labels = <?= json_encode(array_map(fn($r) => date('M y', strtotime($r['m'] . '-01')), $suratPerBulan)) ?>;
  var values = <?= json_encode(array_map(fn($r) => (int) $r['total'], $suratPerBulan)) ?>;
  new Chart(el, {
    type: 'line',
    data: { labels: labels, datasets: [{ label: 'Surat', data: values, borderColor: green, backgroundColor: 'rgba(18,63,53,.12)', fill: true, tension: .35, pointBackgroundColor: green }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });
})();

(function () {
  var el = document.getElementById('chartGender');
  if (!el) return;
  new Chart(el, {
    type: 'doughnut',
    data: {
      labels: ['Laki-laki', 'Perempuan'],
      datasets: [{ data: [<?= (int) $laki ?>, <?= (int) $perempuan ?>], backgroundColor: [blue, rose], borderWidth: 2, borderColor: '#fff' }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
  });
})();

(function () {
  var el = document.getElementById('chartRw');
  if (!el) return;
  var labels = <?= json_encode(array_map(fn($r) => 'RW ' . ($r['rw'] ?? '?'), $wargaPerRw)) ?>;
  var values = <?= json_encode(array_map(fn($r) => (int) $r['total'], $wargaPerRw)) ?>;
  new Chart(el, {
    type: 'bar',
    data: { labels: labels, datasets: [{ label: 'Warga', data: values, backgroundColor: leaf, borderRadius: 6 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });
})();

(function () {
  var el = document.getElementById('chartTipe');
  if (!el) return;
  var labels = <?= json_encode(array_map(fn($r) => \App\Models\SuratModel::label($r['tipe']), $suratPerTipe)) ?>;
  var values = <?= json_encode(array_map(fn($r) => (int) $r['total'], $suratPerTipe)) ?>;
  new Chart(el, {
    type: 'bar',
    data: { labels: labels, datasets: [{ label: 'Surat', data: values, backgroundColor: amber, borderRadius: 6 }] },
    options: {
      indexAxis: 'y',
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
})();
</script>
<?= $this->endSection() ?>
