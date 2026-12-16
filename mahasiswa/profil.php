<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$profil = db_one($koneksi, 'SELECT id_pengguna, nama_lengkap, nomor_identitas, surel, peran, dibuat_pada FROM pengguna WHERE id_pengguna = ? LIMIT 1', 'i', [$id_user]);

$stat = db_one(
    $koneksi,
    'SELECT COUNT(*) AS total,
            SUM(status = "terbit") AS terbit,
            SUM(status = "terkirim") AS terkirim
     FROM pengajuan WHERE id_pengguna = ?',
    'i',
    [$id_user]
);

$old_info = $_SESSION['old_profil'] ?? $profil;
$galat = $_SESSION['galat_profil'] ?? [];
unset($_SESSION['old_profil'], $_SESSION['galat_profil']);

$judul_halaman = 'Profil Mahasiswa';
$subjudul_halaman = 'Kelola data pribadi dan keamanan kata sandi akun Anda';
$menu_aktif = 'profil';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="profil-grid">
  <aside class="card" aria-label="Ringkasan Identitas Akun">
    <div class="profil-identity">
      <span class="avatar-monogram"><?= e(inisial_nama((string) $profil['nama_lengkap'])) ?></span>
      <div style="min-width: 0;">
        <h2 style="font-size: 1.0625rem; font-weight: 700; margin: 0; overflow: hidden; text-overflow: ellipsis;"><?= e($profil['nama_lengkap']) ?></h2>
        <span class="row-meta tabular">NIM <?= e((string) $profil['nomor_identitas']) ?></span>
      </div>
    </div>

    <dl class="dl-grid" style="grid-template-columns: 1fr;">
      <div class="dl-item">
        <dt>Surel</dt>
        <dd><?= e($profil['surel']) ?></dd>
      </div>
      <div class="dl-item">
        <dt>Peran</dt>
        <dd>Mahasiswa (S1 Sistem Informasi)</dd>
      </div>
      <div class="dl-item">
        <dt>Terdaftar Sejak</dt>
        <dd class="tabular"><?= e(format_tanggal_id($profil['dibuat_pada'])) ?></dd>
      </div>
    </dl>

    <div class="profil-mini-stats" aria-label="Statistik pribadi">
      <div class="mini-stat-box">
        <span class="mini-stat-num tabular"><?= (int) ($stat['total'] ?? 0) ?></span>
        <span class="mini-stat-lbl">Total</span>
      </div>
      <div class="mini-stat-box">
        <span class="mini-stat-num tabular"><?= (int) ($stat['terbit'] ?? 0) ?></span>
        <span class="mini-stat-lbl">Terbit</span>
      </div>
      <div class="mini-stat-box">
        <span class="mini-stat-num tabular"><?= (int) ($stat['terkirim'] ?? 0) ?></span>
        <span class="mini-stat-lbl">Terkirim</span>
      </div>
    </div>
  </aside>

  <div class="stack-gap">
    <article class="card">
      <h2 class="section-heading">Data Pribadi</h2>
      <form action="<?= e(rurl('aksi/ubah_profil.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="jenis" value="info">
        <div class="form-grid">
          <div class="field col-span-2">
            <label for="prof-nama">Nama Lengkap <span class="req" aria-hidden="true">*</span></label>
            <input type="text" id="prof-nama" name="nama_lengkap" class="input<?= !empty($galat['nama_lengkap']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($old_info['nama_lengkap'] ?? '')) ?>" maxlength="150" required>
            <?php if (!empty($galat['nama_lengkap'])): ?><span class="field-error"><?= e($galat['nama_lengkap']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="prof-nim">NIM (Identitas Tetap)</label>
            <input type="text" id="prof-nim" class="input tabular" value="<?= e((string) $profil['nomor_identitas']) ?>" disabled>
          </div>
          <div class="field">
            <label for="prof-email">Surel (Identitas Tetap)</label>
            <input type="email" id="prof-email" class="input" value="<?= e((string) $profil['surel']) ?>" disabled>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
        </div>
      </form>
    </article>

    <article class="card">
      <h2 class="section-heading">Ubah Kata Sandi</h2>
      <form action="<?= e(rurl('aksi/ubah_profil.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="jenis" value="sandi">
        <div class="form-grid">
          <div class="field col-span-2">
            <label for="prof-pass-old">Kata Sandi Saat Ini <span class="req" aria-hidden="true">*</span></label>
            <input type="password" id="prof-pass-old" name="sandi_lama" class="input<?= !empty($galat['sandi_lama']) ? ' is-invalid' : '' ?>" autocomplete="current-password" required>
            <?php if (!empty($galat['sandi_lama'])): ?><span class="field-error"><?= e($galat['sandi_lama']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="prof-pass-new">Kata Sandi Baru <span class="req" aria-hidden="true">*</span></label>
            <input type="password" id="prof-pass-new" name="sandi_baru" class="input<?= !empty($galat['sandi_baru']) ? ' is-invalid' : '' ?>" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
            <?php if (!empty($galat['sandi_baru'])): ?><span class="field-error"><?= e($galat['sandi_baru']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="prof-pass-conf">Konfirmasi Kata Sandi Baru <span class="req" aria-hidden="true">*</span></label>
            <input type="password" id="prof-pass-conf" name="konfirmasi_sandi" class="input<?= !empty($galat['konfirmasi_sandi']) ? ' is-invalid' : '' ?>" autocomplete="new-password" required>
            <?php if (!empty($galat['konfirmasi_sandi'])): ?><span class="field-error"><?= e($galat['konfirmasi_sandi']) ?></span><?php endif; ?>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-secondary">Perbarui Kata Sandi</button>
        </div>
      </form>
    </article>
  </div>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
