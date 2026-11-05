<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class SipedesSeeder extends Seeder { public function run(){
 if (! $this->db->table('sipedes_users')->where('email','admin@sipedes.test')->countAllResults()) $this->db->table('sipedes_users')->insert(['name'=>'Administrator SIPEDES','email'=>'admin@sipedes.test','password_hash'=>password_hash('GantiPassword123!',PASSWORD_DEFAULT),'role'=>'admin','created_at'=>date('Y-m-d H:i:s')]);
 foreach ([['profil-desa','Profil Desa','Data profil resmi belum diperbarui. Silakan lengkapi melalui panel admin.'],['pertanian','Pertanian','Informasi pupuk dan harga perlu diperbarui dari sumber resmi.'],['kemasyarakatan','Kegiatan Aktif','Data kegiatan masyarakat belum dikonfirmasi.'],['layanan','Dokumen & Layanan','Informasi layanan dan formulir resmi perlu diverifikasi petugas desa.'],['mitra','Mitra','Peluang kemitraan masih dalam tahap penjajakan.'],['umkm','Direktori UMKM','Pendataan usaha warga belum tersedia.'],['lainnya','Informasi Lainnya','Konten belum diperbarui.']] as $page) if (! $this->db->table('sipedes_pages')->where('slug',$page[0])->countAllResults()) $this->db->table('sipedes_pages')->insert(['slug'=>$page[0],'title'=>$page[1],'excerpt'=>$page[2],'content'=>$page[2],'status'=>'published','created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
 }}
