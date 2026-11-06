<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="page-heading">
  <div class="container">
    <div class="eyebrow"><span class="eyebrow-line"></span> KABAR DESA</div>
    <h1>Berita &amp; Pengumuman</h1>
    <p>Informasi terbaru yang dipublikasikan untuk warga Desa Penganten.</p>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <?php if ($posts): ?>
      <div class="cards">
        <?php foreach ($posts as $post): ?>
          <article class="card">
            <?php if (! empty($post['cover_image'])): ?>
              <img src="<?= base_url('uploads/' . $post['cover_image']) ?>" alt="" />
            <?php endif ?>
            <h2><a href="<?= site_url('berita/' . $post['slug']) ?>"><?= esc($post['title']) ?></a></h2>
            <p><?= esc($post['excerpt']) ?></p>
          </article>
        <?php endforeach ?>
      </div>
      <?= $pager->links() ?>
    <?php else: ?>
      <p>Belum ada berita yang dipublikasikan.</p>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>