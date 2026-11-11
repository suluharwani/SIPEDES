<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin SIPEDES — Dashboard</title>
<link rel="stylesheet" href="<?= base_url('assets/css/ci4.css') ?>">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head><body class="admin-body">
<header class="admin-header">
  <a href="<?= site_url('admin') ?>">SIPEDES <small>Admin</small></a>
  <nav>
    <a href="<?= site_url('admin') ?>">Dashboard</a>
    <a href="<?= site_url('admin/permohonan-surat') ?>">Permohonan</a>
    <a href="<?= site_url('admin/warga') ?>">Warga</a>
    <a href="<?= site_url('admin/surat') ?>">Surat</a>
    <a href="<?= site_url('admin/halaman') ?>">Halaman</a>
    <a href="<?= site_url('admin/berita') ?>">Berita</a>
    <a href="<?= site_url('admin/media') ?>">Media</a>
    <a href="<?= site_url() ?>" target="_blank">Lihat situs</a>
    <form method="post" action="<?= site_url('keluar') ?>"><?= csrf_field() ?><button>Keluar</button></form>
  </nav>
</header>
<main class="admin-main admin-wide">
<?php if(session('success')): ?><div class="notice success"><?= esc(session('success')) ?></div><?php endif; ?>
<?php if(session('error')): ?><div class="notice error"><?= esc(session('error')) ?></div><?php endif; ?>
<?php if(session('errors')): ?><div class="notice error"><?= esc(implode(' ', session('errors'))) ?></div><?php endif; ?>
<?= $this->renderSection('content') ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body></html>
