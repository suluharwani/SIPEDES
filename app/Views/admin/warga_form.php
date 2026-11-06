<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1><?= empty($item['id']) ? 'Tambah Warga' : 'Edit Warga' ?></h1>
<form method="post" action="<?= empty($item['id']) ? site_url('admin/warga') : site_url('admin/warga/' . $item['id']) ?>" class="form-card">
  <?= csrf_field() ?>
  <label>NIK (16 digit) *<input name="nik" maxlength="16" inputmode="numeric" required value="<?= esc(old('nik', $item['nik'] ?? '')) ?>"></label>
  <label>Nama lengkap *<input name="nama" required maxlength="150" value="<?= esc(old('nama', $item['nama'] ?? '')) ?>"></label>
  <div class="form-grid">
    <label>Tempat lahir<input name="tempat_lahir" maxlength="100" value="<?= esc(old('tempat_lahir', $item['tempat_lahir'] ?? '')) ?>"></label>
    <label>Tanggal lahir<input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir', $item['tanggal_lahir'] ?? '')) ?>"></label>
    <label>Jenis kelamin
      <select name="jenis_kelamin">
        <option value="">—</option>
        <option value="L" <?= old('jenis_kelamin', $item['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= old('jenis_kelamin', $item['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
      </select>
    </label>
    <label>Agama<input name="agama" maxlength="50" value="<?= esc(old('agama', $item['agama'] ?? '')) ?>"></label>
    <label>Pekerjaan<input name="pekerjaan" maxlength="100" value="<?= esc(old('pekerjaan', $item['pekerjaan'] ?? '')) ?>"></label>
    <label>Status kawin<input name="status_kawin" maxlength="30" value="<?= esc(old('status_kawin', $item['status_kawin'] ?? '')) ?>"></label>
    <label>Kewarganegaraan<input name="kewarganegaraan" maxlength="20" value="<?= esc(old('kewarganegaraan', $item['kewarganegaraan'] ?? 'WNI')) ?>"></label>
    <label>No. Telepon<input name="no_telepon" maxlength="20" value="<?= esc(old('no_telepon', $item['no_telepon'] ?? '')) ?>"></label>
    <label>Email<input type="email" name="email" maxlength="150" value="<?= esc(old('email', $item['email'] ?? '')) ?>"></label>
  </div>
  <label>Alamat<textarea name="alamat" rows="3" maxlength="500"><?= esc(old('alamat', $item['alamat'] ?? '')) ?></textarea></label>
  <div class="form-grid">
    <label>RT<input name="rt" maxlength="10" value="<?= esc(old('rt', $item['rt'] ?? '')) ?>"></label>
    <label>RW<input name="rw" maxlength="10" value="<?= esc(old('rw', $item['rw'] ?? '')) ?>"></label>
    <label>Kecamatan<input name="kecamatan" maxlength="100" value="<?= esc(old('kecamatan', $item['kecamatan'] ?? '')) ?>"></label>
    <label>Kabupaten/Kota<input name="kab_kota" maxlength="100" value="<?= esc(old('kab_kota', $item['kab_kota'] ?? '')) ?>"></label>
  </div>
  <div class="form-actions"><button class="button" type="submit">Simpan</button><a href="<?= site_url('admin/warga') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
