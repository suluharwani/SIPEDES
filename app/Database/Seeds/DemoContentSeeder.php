<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $pages = [
            ['profil-desa', 'Profil Desa Penganten', 'Konten contoh berbasis sumber publik; perlu diverifikasi Pemerintah Desa sebelum menjadi informasi resmi.', "Desa Penganten berada di Kecamatan Klambu, Kabupaten Grobogan, Jawa Tengah.\n\nMenurut publikasi Kecamatan Klambu Dalam Angka, luas wilayah Desa Penganten pada data penggunaan lahan tahun 2022 tercatat 782 hektare. Rinciannya: sawah 143 ha, lahan pertanian bukan sawah 268 ha, dan lahan bukan pertanian 371 ha.\n\nSumber: BPS Kabupaten Grobogan, Kecamatan Klambu Dalam Angka 2023. Konten ini adalah data contoh untuk portal dan bukan pengganti profil resmi desa."],
            ['pertanian', 'Pertanian', 'Informasi contoh untuk menampilkan fokus pertanian; harga, stok, dan alokasi harus diperbarui dari sumber resmi.', "Pertanian merupakan konteks penting bagi wilayah Klambu. Data penggunaan lahan 2022 mencatat 143 ha sawah di Desa Penganten.\n\nUntuk harga komoditas, informasi pupuk subsidi, maupun jadwal layanan pertanian, portal ini belum menampilkan angka operasional. Data tersebut harus berasal dari BPP Kecamatan Klambu atau sumber resmi pemerintah yang diperbarui.\n\nSumber konteks lahan: BPS Kabupaten Grobogan, Kecamatan Klambu Dalam Angka 2023."],
            ['kemasyarakatan', 'Kegiatan Aktif', 'Halaman contoh untuk publikasi kegiatan tanpa data pribadi warga.', "Halaman ini disiapkan untuk publikasi kegiatan Posyandu, pemuda, Karang Taruna, dan kegiatan gotong royong setelah berita, jadwal, serta dokumentasi disetujui pengelola desa.\n\nTidak ada jadwal atau nama pengurus yang ditampilkan pada data contoh ini. Pengisian dilakukan melalui panel admin agar informasi yang dipublikasikan dapat dipertanggungjawabkan."],
            ['layanan', 'Dokumen & Layanan', 'Ruang informasi layanan warga; persyaratan dan formulir harus diverifikasi petugas desa.', "Portal menyediakan tempat untuk panduan permohonan surat, unduhan formulir, serta kanal pengaduan.\n\nData contoh ini belum menggantikan formulir resmi atau persyaratan administrasi. Sebelum publikasi, petugas desa perlu menambahkan tautan formulir yang sah, biaya bila ada, alur layanan, dan kontak resmi."],
            ['mitra', 'Mitra & Ekonomi Desa', 'Informasi contoh yang memisahkan fakta publik dari layanan yang belum tersedia.', "Pemerintah Provinsi Jawa Tengah memberitakan peresmian pasar desa yang dikelola BUMDes di Desa Penganten pada 18 Maret 2021. Pembangunannya diberitakan berlangsung bertahap sejak 2017 hingga 2021.\n\nHalaman ini dapat dipakai untuk menampilkan mitra aktif setelah ada persetujuan, ruang lingkup kerja sama, dan kontak publik. Sewa alat tani, alat berat, combine harvester, atau drone belum dicantumkan sebagai layanan tersedia.\n\nSumber: berita Pemerintah Provinsi Jawa Tengah tentang peresmian pasar desa."],
            ['umkm', 'Direktori UMKM', 'Data contoh untuk direktori; profil usaha hanya boleh dipublikasikan setelah persetujuan pemilik.', "Pemerintah Kecamatan Klambu pada Januari 2026 menyebut pembangunan Koperasi Desa Merah Putih di Desa Penganten sebagai bagian penguatan ekonomi desa.\n\nDirektori UMKM di portal ini belum memuat identitas usaha nyata. Tambahkan nama usaha, produk, kontak publik, dan persetujuan pemilik melalui panel admin sebelum dipublikasikan.\n\nSumber konteks: berita Pemerintah Kecamatan Klambu, 12 Januari 2026."],
            ['lainnya', 'Informasi Lainnya', 'Kumpulan informasi contoh dan tautan rujukan publik.', "Desa Penganten tercantum dalam dokumen perencanaan usulan pembangunan Kecamatan Klambu untuk tahun 2026.\n\nHalaman ini dapat memuat peta, pengumuman, transparansi informasi, dan rujukan layanan pemerintah. Seluruh konten harus diberi tanggal pemutakhiran dan sumber sebelum menjadi informasi resmi.\n\nSumber: Rekapitulasi DURKP 2026 Kecamatan Klambu, dipublikasikan 5 Februari 2025."],
        ];
        foreach ($pages as [$slug, $title, $excerpt, $content]) {
            $data = compact('title', 'excerpt', 'content') + ['status' => 'published', 'updated_at' => $now];
            $existing = $this->db->table('sipedes_pages')->where('slug', $slug)->get()->getRowArray();
            if ($existing) $this->db->table('sipedes_pages')->where('id', $existing['id'])->update($data);
            else $this->db->table('sipedes_pages')->insert($data + ['slug' => $slug, 'created_at' => $now]);
        }
        $posts = [
            ['profil-wilayah-penganten', 'Contoh: Profil wilayah Desa Penganten diperbarui', 'Ringkasan berbasis publikasi BPS mengenai luas wilayah dan penggunaan lahan Desa Penganten.', 'Konten contoh. Publikasi BPS Kabupaten Grobogan mencatat luas Desa Penganten 782 hektare pada data penggunaan lahan tahun 2022. Data harus diperiksa kembali sebelum digunakan sebagai laporan resmi.', '2026-11-03 08:00:00'],
            ['pasar-desa-bumdes', 'Contoh: Riwayat pasar desa dikelola BUMDes', 'Berita Pemprov Jateng mencatat peresmian pasar desa di Desa Penganten pada 18 Maret 2021.', 'Konten contoh berdasarkan berita Pemerintah Provinsi Jawa Tengah. Portal tidak menyimpulkan status operasional pasar saat ini; informasi tersebut perlu dikonfirmasi pengelola.', '2026-11-02 08:00:00'],
            ['koperasi-desa-merah-putih', 'Contoh: Informasi penguatan ekonomi desa', 'Pemerintah Kecamatan Klambu memberitakan pembangunan Koperasi Desa Merah Putih di Desa Penganten pada Januari 2026.', 'Konten contoh berdasarkan berita Kecamatan Klambu. Informasi unit layanan, kontak, dan status operasional koperasi perlu diverifikasi sebelum dipublikasikan sebagai informasi layanan.', '2026-11-01 08:00:00'],
        ];
        foreach ($posts as [$slug, $title, $excerpt, $content, $published]) {
            $data = compact('title', 'excerpt', 'content') + ['status' => 'published', 'published_at' => $published, 'updated_at' => $now];
            $existing = $this->db->table('sipedes_posts')->where('slug', $slug)->get()->getRowArray();
            if ($existing) $this->db->table('sipedes_posts')->where('id', $existing['id'])->update($data);
            else $this->db->table('sipedes_posts')->insert($data + ['slug' => $slug, 'created_at' => $now]);
        }
    }
}
