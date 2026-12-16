<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

if (!empty($_SESSION['pengguna']['peran'])) {
    alihkan($_SESSION['pengguna']['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
}

if ((string) ($_GET['asal'] ?? '') === 'beranda') {
    unset($_SESSION['tujuan_setelah_masuk']);
}

$judul_halaman = 'Masuk';
$flash = ambil_flash();
$surel_lama = (string) ($_SESSION['old_masuk_surel'] ?? '');
unset($_SESSION['old_masuk_surel']);

require __DIR__ . '/komponen/kepala.php';
require __DIR__ . '/komponen/panel_auth.php';
?>
    <div class="auth-card">
      <h1>Masuk ke RAMS</h1>
      <p class="auth-card-sub">Gunakan surel dan kata sandi akun Anda.</p>

      <?php if ($flash): ?>
        <?php
        $flash_cls = 'alert-danger';
        if ($flash['tipe'] === 'sukses') {
            $flash_cls = 'alert-success';
        } elseif ($flash['tipe'] === 'info') {
            $flash_cls = 'alert-info';
        }
        ?>
        <div class="alert <?= $flash_cls ?>" role="alert" style="margin-bottom: 16px;">
          <span class="alert-text"><?= e($flash['pesan']) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(rurl('autentikasi.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label for="login-email">Surel <span class="req" aria-hidden="true">*</span></label>
          <input type="email" id="login-email" name="surel" class="input" value="<?= e($surel_lama) ?>" placeholder="nama@student.undiksha.ac.id" autocomplete="email" required>
        </div>

        <div class="field">
          <div class="field-label-row">
            <label for="login-password">Kata Sandi <span class="req" aria-hidden="true">*</span></label>
            <a href="<?= e(rurl('lupa_sandi.php')) ?>" class="auth-forgot-link">Lupa kata sandi?</a>
          </div>
          <input type="password" id="login-password" name="kata_sandi" class="input" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Masuk ke Dasbor</button>
      </form>

      <p class="field-hint" style="margin: 18px 0 0; text-align: center;">
        Belum punya akun mahasiswa? <a href="<?= e(rurl('daftar.php')) ?>" class="link-external">Daftar di sini</a>
      </p>
    </div>
  </main>
</div>
<script src="<?= e(rurl('aset/js/skrip.js')) ?>" defer></script>
</body>
</html>
