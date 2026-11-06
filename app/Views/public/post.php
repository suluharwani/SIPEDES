<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="page-heading">
  <div class="container">
    <div class="eyebrow"><span class="eyebrow-line"></span> BERITA DESA</div>
    <h1><?= esc($post['title']) ?></h1>
    <p><?= $post['published_at'] ? esc(date('d M Y', strtotime($post['published_at']))) : '' ?></p>
  </div>
</section>
<article class="section-pad">
  <div class="container prose">
    <?php if (! empty($post['cover_image'])): ?>
      <img class="cover" src="<?= base_url('uploads/' . $post['cover_image']) ?>" alt="<?= esc($post['title']) ?>" />
    <?php endif ?>
    <div><?= nl2br(esc($post['content'])) ?></div>
  </div>
</article>
<?= $this->endSection() ?>