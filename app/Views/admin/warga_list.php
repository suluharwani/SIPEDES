<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="heading-row"><h1>Data Warga</h1><a class="button" href="<?= site_url('admin/warga/baru') ?>">+ Tambah Warga</a></div>
<p class="hint">Gunakan pencarian untuk menemukan warga berdasarkan NIK, nama, RT, atau RW. Klik Detail untuk melihat riwayat surat.</p>
<div class="dt-wrap">
<table id="wargaTable" class="display dt-table" style="width:100%">
  <thead>
    <tr><th>NIK</th><th>Nama</th><th>Jenis Kelamin</th><th>RT</th><th>RW</th><th>Surat</th><th>Aksi</th></tr>
  </thead>
</table>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
  $('#wargaTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: '<?= site_url('admin/warga/datatables') ?>',
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[1, 'asc']],
    columns: [
      { data: 'nik', orderable: true },
      { data: 'nama', orderable: true },
      { data: 'jk', orderable: true },
      { data: 'rt', orderable: true },
      { data: 'rw', orderable: true },
      { data: 'jumlah_surat', orderable: true },
      { data: 'aksi', orderable: false, searchable: false, className: 'dt-aksi' }
    ]
  });
});
</script>
<?= $this->endSection() ?>
