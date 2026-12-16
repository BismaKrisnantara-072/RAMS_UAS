<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

if (!empty($_SESSION['pengguna']['peran'])) {
    alihkan($_SESSION['pengguna']['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
}

$judul_halaman = 'Registrasi Mahasiswa';
$flash = ambil_flash();
$lama = $_SESSION['old_daftar'] ?? [];
$galat = $_SESSION['galat_daftar'] ?? [];
unset($_SESSION['old_daftar'], $_SESSION['galat_daftar']);

require __DIR__ . '/komponen/kepala.php';
require __DIR__ . '/komponen/panel_auth.php';
?>
    <div class="auth-card">
      <h1>Registrasi Mahasiswa</h1>
      <p class="auth-card-sub">Buat akun mahasiswa dengan NIM aktif Program Studi.</p>

      <?php if ($flash): ?>
        <div class="alert <?= $flash['tipe'] === 'sukses' ? 'alert-success' : 'alert-danger' ?>" role="alert" style="margin-bottom: 16px;">
          <span class="alert-text"><?= e($flash['pesan']) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(rurl('proses_daftar.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="field">
          <label for="reg-nama">Nama Lengkap <span class="req" aria-hidden="true">*</span></label>
          <input type="text" id="reg-nama" name="nama_lengkap" class="input<?= !empty($galat['nama_lengkap']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['nama_lengkap'] ?? '')) ?>" maxlength="150" required>
          <?php if (!empty($galat['nama_lengkap'])): ?><span class="field-error"><?= e($galat['nama_lengkap']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reg-nim">NIM <span class="req" aria-hidden="true">*</span></label>
          <input type="text" id="reg-nim" name="nomor_identitas" class="input tabular<?= !empty($galat['nomor_identitas']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['nomor_identitas'] ?? '')) ?>" maxlength="10" minlength="10" inputmode="numeric" pattern="[0-9]{2}15091[0-9]{3}" placeholder="Contoh: 2415091001" required>
          <span class="field-hint">10 digit angka NIM SI Undiksha (contoh: 2415091001).</span>
          <?php if (!empty($galat['nomor_identitas'])): ?><span class="field-error"><?= e($galat['nomor_identitas']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reg-surel">Surel <span class="req" aria-hidden="true">*</span></label>
          <input type="email" id="reg-surel" name="surel" class="input<?= !empty($galat['surel']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['surel'] ?? '')) ?>" maxlength="150" placeholder="nama@student.undiksha.ac.id" autocomplete="email" required>
          <span class="field-hint">Wajib menggunakan surel resmi @student.undiksha.ac.id.</span>
          <?php if (!empty($galat['surel'])): ?><span class="field-error"><?= e($galat['surel']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reg-sandi">Kata Sandi <span class="req" aria-hidden="true">*</span></label>
          <input type="password" id="reg-sandi" name="kata_sandi" class="input<?= !empty($galat['kata_sandi']) ? ' is-invalid' : '' ?>" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
          <?php if (!empty($galat['kata_sandi'])): ?><span class="field-error"><?= e($galat['kata_sandi']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reg-konf">Konfirmasi Kata Sandi <span class="req" aria-hidden="true">*</span></label>
          <input type="password" id="reg-konf" name="konfirmasi_sandi" class="input<?= !empty($galat['konfirmasi_sandi']) ? ' is-invalid' : '' ?>" autocomplete="new-password" required>
          <?php if (!empty($galat['konfirmasi_sandi'])): ?><span class="field-error"><?= e($galat['konfirmasi_sandi']) ?></span><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Buat Akun Mahasiswa</button>
      </form>

      <p class="field-hint" style="margin: 18px 0 0; text-align: center;">
        Sudah punya akun? <a href="<?= e(rurl('masuk.php')) ?>" class="link-external">Masuk di sini</a>
      </p>
    </div>
  </main>
</div>
<script src="<?= e(rurl('aset/js/skrip.js')) ?>" defer></script>
</body>
</html>
