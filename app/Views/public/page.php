<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="page-heading">
  <div class="container">
    <div class="eyebrow"><span class="eyebrow-line"></span> INFORMASI DESA</div>
    <h1><?= esc($page['title']) ?></h1>
    <p><?= esc($page['excerpt']) ?></p>
  </div>
</section>
<article class="section-pad">
  <div class="container prose">
    <?php if ($page['slug'] === 'layanan'): ?>
      <img class="cover service-poster" src="<?= base_url('assets/images/poster-layanan-satu-pintu.svg') ?>" alt="Poster layanan desa satu pintu SIPEDES" />
    <?php elseif (! empty($page['cover_image'])): ?>
      <img class="cover" src="<?= base_url('uploads/' . $page['cover_image']) ?>" alt="<?= esc($page['title']) ?>" />
    <?php endif ?>
    <div><?= nl2br(esc($page['content'])) ?></div>
  </div>
</article>
<?php if ($page['slug'] === 'layanan'): ?>
  <?= view('public/partials/surat_request', ['suratTipes' => $suratTipes ?? \App\Models\SuratModel::TIPES, 'returnTo' => 'layanan']) ?>
<?php endif; ?>
<?= $this->endSection() ?>