<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="hero" id="beranda">
  <div class="container hero-grid">
    <div class="hero-copy">
      <div class="eyebrow">
        <span class="eyebrow-line"></span> DESA PENGANTEN · KLAMBU · GROBOGAN
      </div>
      <h1>Penganten,<br /><em>tumbuh bersama.</em></h1>
      <p class="hero-lede">
        Selamat datang di portal Desa Penganten, Kecamatan Klambu,
        Kabupaten Grobogan, Jawa Tengah. Kenali potensi desa, temukan
        layanan, dan jelajahi peluang kolaborasi yang tumbuh bersama
        warga.
      </p>
      <div class="hero-actions">
        <a class="button button-primary" href="<?= site_url('halaman/layanan') ?>#unduh-formulir">
          Urus dokumen <span aria-hidden="true">→</span>
        </a>
        <a class="text-link" href="<?= site_url('halaman/layanan') ?>#perizinan">
          Perizinan <span aria-hidden="true">→</span>
        </a>
      </div>
      <div class="hero-proof">
        <div class="proof-avatars" aria-hidden="true">
          <span>W</span><span>D</span><span>M</span>
        </div>
        <p>
          <strong>Ruang tumbuh bersama</strong><br />Warga, pemerintah,
          mitra.
        </p>
      </div>
    </div>
    <div class="hero-art">
      <div class="art-frame">
        <img
          src="<?= base_url('assets/images/hero-village.svg') ?>"
          alt="Ilustrasi lanskap Desa Penganten"
          fetchpriority="high"
        />
        <div class="art-caption">
          <span class="caption-icon" aria-hidden="true">✳</span>
          <span>
            <strong>Desa Penganten</strong>
            <small>Klambu, Grobogan.</small>
          </span>
        </div>
      </div>
      <div class="sun-disc" aria-hidden="true"></div>
      <span class="art-index">PENGANTEN — JAWA TENGAH</span>
    </div>
  </div>
  <div class="container hero-bottom">
    <span>POTENSI LOKAL</span>
    <span class="hero-bottom-line"></span>
    <span>KOLABORASI INKLUSIF</span>
    <a href="<?= site_url('halaman/lainnya') ?>#keunggulan" aria-label="Gulir ke keunggulan desa">↓</a>
  </div>
</section>

<section class="quick-access" aria-label="Akses cepat layanan warga">
  <div class="container">
    <div class="quick-access-heading">
      <div>
        <span class="quick-access-kicker">LAYANAN WARGA</span>
        <h2>Butuh dokumen atau izin?</h2>
      </div>
      <p>
        Pilih kebutuhan Anda untuk langsung melihat formulir, persyaratan,
        atau kanal bantuan petugas.
      </p>
    </div>
    <div class="quick-access-grid">
      <a class="quick-link" href="<?= site_url('halaman/layanan') ?>#unduh-formulir">
        <span class="quick-link-icon" aria-hidden="true">↓</span>
        <span><small>DOKUMEN</small><strong>Unduh formulir</strong></span>
        <span class="quick-link-arrow" aria-hidden="true">→</span>
      </a>
      <a class="quick-link" href="<?= site_url('halaman/layanan') ?>#perizinan">
        <span class="quick-link-icon" aria-hidden="true">✓</span>
        <span><small>PERIZINAN</small><strong>Pengantar &amp; izin</strong></span>
        <span class="quick-link-arrow" aria-hidden="true">→</span>
      </a>
      <a class="quick-link" href="<?= site_url('halaman/layanan') ?>#surat-keterangan">
        <span class="quick-link-icon" aria-hidden="true">⌂</span>
        <span><small>SURAT KETERANGAN</small><strong>Tanya kebutuhan surat</strong></span>
        <span class="quick-link-arrow" aria-hidden="true">→</span>
      </a>
      <a class="quick-link quick-link-report" href="<?= site_url('halaman/layanan') ?>#lapor-desa">
        <span class="quick-link-icon" aria-hidden="true">!</span>
        <span><small>PENGADUAN WARGA</small><strong>Lapor ke desa</strong></span>
        <span class="quick-link-arrow" aria-hidden="true">→</span>
      </a>
    </div>
  </div>
</section>

<section class="home-updates" aria-labelledby="info-terbaru">
  <div class="container">
    <div class="home-updates-heading">
      <div>
        <span class="quick-access-kicker">INFO TERBARU</span>
        <h2 id="info-terbaru">Informasi yang<br /><em>perlu diketahui.</em></h2>
      </div>
      <a class="under-link" href="<?= site_url('halaman/lainnya') ?>#berita">
        Lihat semua kabar <span aria-hidden="true">→</span>
      </a>
    </div>
    <div class="home-update-list">
      <a class="home-update-featured" href="<?= site_url('halaman/layanan') ?>#panduan-layanan">
        <span class="home-update-type"><b>PENTING</b><time datetime="2026-11-05">05 NOV 2026</time></span>
        <span class="home-update-copy">
          <strong>Periksa persyaratan sebelum datang ke kantor desa</strong>
          <small>Siapkan dokumen sesuai arahan petugas agar pengurusan layanan lebih lancar.</small>
        </span>
        <span class="home-update-arrow" aria-hidden="true">→</span>
      </a>
      <a href="<?= site_url('halaman/layanan') ?>#unduh-formulir">
        <span class="home-update-type"><span>DOKUMEN</span><time datetime="2026-11-05">05 NOV 2026</time></span>
        <span class="home-update-copy">
          <strong>Formulir layanan warga tersedia untuk diunduh</strong>
          <small>Gunakan sebagai bahan awal sebelum mengurus ke kantor desa.</small>
        </span>
        <span class="home-update-arrow" aria-hidden="true">→</span>
      </a>
      <a href="<?= site_url('halaman/layanan') ?>#perizinan">
        <span class="home-update-type"><span>PERIZINAN</span><time datetime="2026-11-05">04 NOV 2026</time></span>
        <span class="home-update-copy">
          <strong>Butuh pengantar perizinan?</strong>
          <small>Lihat penjelasan dan hubungi petugas desa untuk konfirmasi persyaratan.</small>
        </span>
        <span class="home-update-arrow" aria-hidden="true">→</span>
      </a>
      <a href="<?= site_url('halaman/kemasyarakatan') ?>#transparansi">
        <span class="home-update-type"><span>KEGIATAN</span><time datetime="2026-11-05">03 NOV 2026</time></span>
        <span class="home-update-copy">
          <strong>Pantau kegiatan dan transparansi desa</strong>
          <small>Lihat status kegiatan yang dipublikasikan untuk warga.</small>
        </span>
        <span class="home-update-arrow" aria-hidden="true">→</span>
      </a>
    </div>
    <p class="home-updates-note">
      Tampilan daftar informasi untuk tahap desain. Informasi dan
      persyaratan dapat berubah; pastikan kembali kepada petugas desa
      sebelum mengajukan layanan.
    </p>
  </div>
</section>

<section class="intro section-pad" id="profil">
  <div class="container intro-grid">
    <div>
      <div class="eyebrow">
        <span class="eyebrow-line"></span> PROFIL DESA
      </div>
      <h2>Desa Penganten,<br /><em>tumbuh bersama.</em></h2>
    </div>
    <div class="intro-text">
      <p>
        Desa Penganten berada di Kecamatan Klambu, Kabupaten Grobogan,
        Provinsi Jawa Tengah. Desa ini memiliki kegiatan masyarakat,
        potensi ekonomi lokal, serta semangat kolaborasi warga.
      </p>
      <a class="under-link" href="<?= site_url('halaman/lainnya') ?>#keunggulan">
        Lihat potensi dan keunggulan <span aria-hidden="true">↗</span>
      </a>
    </div>
  </div>
  <div class="container values-row">
    <div class="value">
      <span class="value-no">01</span>
      <div>
        <strong>Berangkat dari aset lokal</strong>
        <p>Potensi yang ada dikembangkan bersama warga.</p>
      </div>
    </div>
    <div class="value">
      <span class="value-no">02</span>
      <div>
        <strong>Ekonomi inklusif</strong>
        <p>Peluang usaha membuka manfaat bagi masyarakat.</p>
      </div>
    </div>
    <div class="value">
      <span class="value-no">03</span>
      <div>
        <strong>Kolaborasi berkelanjutan</strong>
        <p>Kemitraan dibangun dengan tata kelola yang jelas.</p>
      </div>
    </div>
  </div>
</section>

<section class="transparency-preview">
  <div class="container transparency-preview-inner">
    <div>
      <span class="community-kicker">FOKUS DESA · TRANSPARANSI</span>
      <h2>Kegiatan aktif, informasi terbuka.</h2>
      <p>
        Pantau kegiatan masyarakat, status pelaksanaan, dan laporan
        setelah kegiatan. Informasi terbaru perlu diperbarui oleh
        pengelola desa.
      </p>
    </div>
    <a href="<?= site_url('halaman/kemasyarakatan') ?>#transparansi">
      Lihat transparansi kegiatan <span aria-hidden="true">→</span>
    </a>
  </div>
</section>

<section class="landing-menu section-pad">
  <div class="container">
    <div class="landing-menu-heading">
      <div>
        <div class="eyebrow">
          <span class="eyebrow-line"></span> PILIH INFORMASI
        </div>
        <h2>Semua kebutuhan,<br /><em>di tempatnya.</em></h2>
      </div>
      <p>
        Jelajahi informasi desa lewat halaman khusus agar layanan dan
        informasi penting lebih mudah ditemukan.
      </p>
    </div>
    <div class="landing-menu-grid">
      <?php foreach ($pages as $page): ?>
        <a href="<?= site_url('halaman/' . $page['slug']) ?>">
          <span>INFORMASI</span>
          <strong><?= esc($page['title']) ?></strong>
          <small><?= esc($page['excerpt']) ?></small>
          <b>Jelajahi →</b>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>