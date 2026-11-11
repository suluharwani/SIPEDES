<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="heading-row">
  <h1>Permohonan Surat Online</h1>
</div>
<p class="hint">Daftar permintaan surat dari halaman depan. Tinjau data, verifikasi NIK/identitas, lalu setujui (buat surat) atau tolak.</p>
<div class="dt-toolbar">
  <label>Filter status:
    <select id="statusFilter">
      <option value="">Semua status</option>
      <?php foreach ($statuses as $key => $label): ?>
        <option value="<?= esc($key) ?>" <?= $key === 'pending' ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
</div>
<div class="dt-wrap">
  <table id="permohonanTable" class="display dt-table" style="width:100%">
    <thead>
      <tr>
        <th>Diajukan</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>NIK</th>
        <th>No. WhatsApp</th>
        <th>Jenis Surat</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
  </table>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
  var table = $('#permohonanTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= site_url('admin/permohonan-surat/datatables') ?>',
      data: function (d) { d.status = $('#statusFilter').val(); }
    },
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[0, 'desc']],
    columns: [
      { data: 'created_at' },
      { data: 'kode' },
      { data: 'nama' },
      { data: 'nik' },
      { data: 'no_whatsapp' },
      { data: 'tipe' },
      { data: 'status', className: 'dt-status' },
      { data: 'aksi', orderable: false, searchable: false, className: 'dt-aksi' }
    ]
  });
  $('#statusFilter').on('change', function () { table.ajax.reload(); });
});
</script>
<?= $this->endSection() ?>
