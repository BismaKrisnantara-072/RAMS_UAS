<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$daftar = db_all(
    $koneksi,
    'SELECT u.id_pengguna, u.nama_lengkap, u.nomor_identitas, u.surel, u.peran, u.dibuat_pada,
            COUNT(p.id_pengajuan) AS jml_pengajuan
     FROM pengguna u
     LEFT JOIN pengajuan p ON p.id_pengguna = u.id_pengguna
     GROUP BY u.id_pengguna, u.nama_lengkap, u.nomor_identitas, u.surel, u.peran, u.dibuat_pada
     ORDER BY FIELD(u.peran, "media", "mahasiswa"), u.dibuat_pada DESC'
);

$lama = $_SESSION['old_pengguna'] ?? [];
$galat = $_SESSION['galat_pengguna'] ?? [];
unset($_SESSION['old_pengguna'], $_SESSION['galat_pengguna']);

$judul_halaman = 'Kelola Pengguna';
$subjudul_halaman = 'Daftar akun mahasiswa serta pembuatan akun petugas Tim Media';
$menu_aktif = 'pengguna';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="split-detail">
  <article class="card">
    <div class="rail-head">
      <h2 class="rail-title">Pengguna Terdaftar</h2>
      <span class="row-meta tabular"><?= count($daftar) ?> akun</span>
    </div>

    <div class="table-wrap responsive-table">
      <table>
        <thead>
          <tr>
            <th>Prestasi</th>
            <th>Identitas</th>
            <th>Peran</th>
            <th>Pengajuan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $u): ?>
            <tr>
              <td data-label="Prestasi">
                <span class="row-title"><?= e($u['nama_lengkap']) ?></span>
                <span class="row-meta"><?= e($u['surel']) ?></span>
              </td>
              <td data-label="Identitas" class="tabular"><?= !empty($u['nomor_identitas']) ? e($u['nomor_identitas']) : '-' ?></td>
              <td data-label="Peran">
                <span class="badge <?= $u['peran'] === 'media' ? 'badge-terbit' : 'badge-terkirim' ?>"><?= $u['peran'] === 'media' ? 'Tim Media' : 'Mahasiswa' ?></span>
              </td>
              <td data-label="Pengajuan" class="tabular"><?= $u['peran'] === 'mahasiswa' ? (int) $u['jml_pengajuan'] : '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>

  <aside class="card sticky-panel" aria-label="Tambah Akun Tim Media">
    <h2 class="section-heading">Tambah Akun Tim Media</h2>
    <p class="field-hint" style="margin: 0 0 14px;">Akun Tim Media hanya dibuat oleh pengelola dan tidak tersedia lewat registrasi publik.</p>

    <form action="<?= e(rurl('aksi/simpan_pengguna.php')) ?>" method="post" novalidate>
      <?= csrf_field() ?>

      <div class="field">
        <label for="u-nama">Nama Lengkap <span class="req" aria-hidden="true">*</span></label>
        <input type="text" id="u-nama" name="nama_lengkap" class="input<?= !empty($galat['nama_lengkap']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['nama_lengkap'] ?? '')) ?>" maxlength="150" required>
        <?php if (!empty($galat['nama_lengkap'])): ?><span class="field-error"><?= e($galat['nama_lengkap']) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="u-nip">NIP / Nomor Identitas (Opsional)</label>
        <input type="text" id="u-nip" name="nomor_identitas" class="input tabular<?= !empty($galat['nomor_identitas']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['nomor_identitas'] ?? '')) ?>" maxlength="30">
        <?php if (!empty($galat['nomor_identitas'])): ?><span class="field-error"><?= e($galat['nomor_identitas']) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="u-surel">Surel <span class="req" aria-hidden="true">*</span></label>
        <input type="email" id="u-surel" name="surel" class="input<?= !empty($galat['surel']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['surel'] ?? '')) ?>" maxlength="150" required>
        <?php if (!empty($galat['surel'])): ?><span class="field-error"><?= e($galat['surel']) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="u-sandi">Kata Sandi <span class="req" aria-hidden="true">*</span></label>
        <input type="password" id="u-sandi" name="kata_sandi" class="input<?= !empty($galat['kata_sandi']) ? ' is-invalid' : '' ?>" placeholder="Minimal 8 karakter" required>
        <?php if (!empty($galat['kata_sandi'])): ?><span class="field-error"><?= e($galat['kata_sandi']) ?></span><?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%;">Buat Akun Tim Media</button>
    </form>
  </aside>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
