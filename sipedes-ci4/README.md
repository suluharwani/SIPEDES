# SIPEDES CI4

Implementasi portal Desa Penganten berbasis CodeIgniter 4.7 dengan halaman publik, panel admin, berita/pengumuman, halaman informasi, dan unggahan gambar.

## Jalankan lokal

1. Pastikan MySQL berjalan di `localhost:3306` dan buat database kosong bernama `sipedes`.
2. Ubah `.env` bila kata sandi root berbeda. Jangan commit `.env`.
3. Jalankan `php spark migrate --all`, lalu `php spark db:seed SipedesSeeder`.
4. Jalankan `php spark serve`, kemudian buka `http://localhost:8080`.

Masuk admin: `admin@sipedes.test` / `GantiPassword123!`. Ganti kata sandi ini segera setelah instalasi melalui database atau fitur manajemen pengguna yang akan ditambahkan sebelum produksi.

Folder web server harus menunjuk ke `public/`, bukan folder proyek.

Konten bawaan adalah contoh/status data belum dikonfirmasi; perbarui melalui `/admin` sebelum dipublikasikan.
