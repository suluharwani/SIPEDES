<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="heading-row"><h1>Daftar Surat</h1><a class="button" href="<?= site_url('admin/surat/baru') ?>">+ Buat Surat</a></div>
<div class="dt-toolbar">
  <label>Filter tipe:
    <select id="tipeFilter">
      <option value="">Semua tipe</option>
      <?php foreach ($tipes as $key => $label): ?>
        <option value="<?= $key ?>"><?= esc($label) ?></option>
      <?php endforeach ?>
    </select>
  </label>
</div>
<div class="dt-wrap">
<table id="suratTable" class="display dt-table" style="width:100%">
  <thead>
    <tr><th>Nomor</th><th>Warga</th><th>Tipe</th><th>Tanggal Terbit</th><th>Aksi</th></tr>
  </thead>
</table>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
  var table = $('#suratTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= site_url('admin/surat/datatables') ?>',
      data: function (d) { d.tipe = $('#tipeFilter').val(); }
    },
    language: { url: 'https://cdn.datatables.net/plug-ins/2.0.0/i18n/id.json' },
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[3, 'desc']],
    columns: [
      { data: 'nomor', orderable: true },
      { data: 'warga', orderable: true },
      { data: 'tipe', orderable: true },
      { data: 'tanggal', orderable: true },
      { data: 'aksi', orderable: false, searchable: false, className: 'dt-aksi' }
    ]
  });
  $('#tipeFilter').on('change', function () { table.ajax.reload(); });
});
</script>
<?= $this->endSection() ?>
