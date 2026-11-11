<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#123f35" />
    <meta name="description" content="Portal Desa Penganten: informasi layanan, pertanian, kemasyarakatan, mitra, UMKM, dan potensi desa." />
    <title><?= esc($title ?? 'SIPEDES — Portal Desa Digital') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/ci4.css') ?>" />
  </head>
  <body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <div class="announcement">
      <div class="container announcement-inner">
        <span class="live-dot"></span>
        <span>Portal informasi Desa Penganten</span>
        <a href="https://aduan.grobogan.go.id/" target="_blank" rel="noopener noreferrer">
          Aduan tingkat kabupaten: LAPORBUP
          <span aria-hidden="true">↗</span>
        </a>
      </div>
    </div>
    <header class="site-header">
      <div class="container nav-wrap">
        <a class="brand" href="<?= site_url() ?>" aria-label="SIPEDES, beranda">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 40 40">
              <path d="M5 19.5 20 7l15 12.5v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z" />
              <path d="M15 35V22h10v13M3 19l17-14 17 14" />
              <path d="M9 17h22" />
            </svg>
          </span>
          <span class="brand-copy">
            <strong>SIPEDES</strong>
            <small>Portal Desa Digital</small>
          </span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu">
          <span></span><span></span>
        </button>
        <nav id="primary-nav" class="primary-nav" aria-label="Navigasi utama">
          <a class="nav-link" href="<?= site_url() ?>">Beranda</a>
          <a class="nav-link" href="<?= site_url('halaman/pertanian') ?>">Pertanian</a>
          <a class="nav-link" href="<?= site_url('halaman/kemasyarakatan') ?>">Kegiatan aktif</a>
          <a class="nav-link" href="<?= site_url('halaman/layanan') ?>">Layanan</a>
          <a class="nav-link" href="<?= site_url('cek-permohonan') ?>">Cek Status</a>
          <a class="nav-link" href="<?= site_url('halaman/mitra') ?>">Mitra</a>
          <a class="nav-link" href="<?= site_url('halaman/umkm') ?>">UMKM</a>
          <a class="nav-link" href="<?= site_url('halaman/lainnya') ?>">Lainnya</a>
          <a class="nav-cta nav-cta-report" href="<?= site_url('halaman/layanan') ?>#lapor-desa">
            Lapor <span aria-hidden="true">↗</span>
          </a>
        </nav>
      </div>
    </header>
    <main id="main">
      <?= $this->renderSection('content') ?>
    </main>
    <footer class="site-footer">
      <div class="container footer-main">
        <a class="brand" href="<?= site_url() ?>" aria-label="SIPEDES, beranda">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 40 40">
              <path d="M5 19.5 20 7l15 12.5v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z" />
              <path d="M15 35V22h10v13M3 19l17-14 17 14" />
              <path d="M9 17h22" />
            </svg>
          </span>
          <span class="brand-copy">
            <strong>SIPEDES</strong>
            <small>Portal Desa Digital</small>
          </span>
        </a>
        <p class="footer-motto">
          Berakar pada kebersamaan.<br />Bertumbuh untuk masa depan.
        </p>
        <div class="footer-links">
          <a href="<?= site_url() ?>">Beranda</a>
          <a href="<?= site_url('halaman/pertanian') ?>">Pertanian</a>
          <a href="<?= site_url('halaman/kemasyarakatan') ?>">Kegiatan aktif</a>
          <a href="<?= site_url('halaman/layanan') ?>">Layanan</a>
          <a href="<?= site_url('cek-permohonan') ?>">Cek Status</a>
          <a href="<?= site_url('halaman/mitra') ?>">Mitra</a>
          <a href="<?= site_url('halaman/umkm') ?>">UMKM</a>
          <a href="<?= site_url('halaman/lainnya') ?>">Lainnya</a>
          <a href="<?= site_url('halaman/lainnya') ?>#peta-desa">Peta desa</a>
          <a href="<?= site_url('halaman/pertanian') ?>#harga-komoditas">Harga komoditas</a>
          <a href="<?= site_url('halaman/layanan') ?>#panduan-layanan">Panduan layanan</a>
        </div>
        <div class="footer-address" id="alamat-kantor">
          <span>PEMERINTAH DESA PENGANTEN</span>
          <p>Kecamatan Klambu<br />Kabupaten Grobogan, Jawa Tengah</p>
          <a href="https://penganten-grobogan.desa.id/" target="_blank" rel="noopener noreferrer">
            Situs resmi desa ↗
          </a>
        </div>
      </div>
      <div class="container footer-bottom">
        <span>© <span data-current-year><?= date('Y') ?></span> SIPEDES · Portal Desa Penganten</span>
        <a href="<?= site_url() ?>#beranda">Kembali ke beranda ↑</a>
        <span>Informasi resmi menunggu pembaruan desa</span>
      </div>
    </footer>
    <script src="<?= base_url('assets/js/main.js') ?>" defer></script>
  </body>
</html>
