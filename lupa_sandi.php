<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

if (!empty($_SESSION['pengguna']['peran'])) {
    alihkan($_SESSION['pengguna']['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    wajib_csrf('lupa_sandi.php');

    $surel = strtolower(trim((string) ($_POST['surel'] ?? '')));
    $nim = trim((string) ($_POST['nomor_identitas'] ?? ''));
    $no_wa_raw = trim((string) ($_POST['no_wa'] ?? ''));
    $wa_digits = preg_replace('/\D+/', '', $no_wa_raw) ?? '';

    $galat = [];
    if ($surel === '' || filter_var($surel, FILTER_VALIDATE_EMAIL) === false || preg_match('/^[a-z0-9._%+-]+@student\.undiksha\.ac\.id$/', $surel) !== 1) {
        $galat['surel'] = 'Masukkan surel @student.undiksha.ac.id yang valid.';
    }
    if (preg_match('/^\d{2}15091\d{3}$/', $nim) !== 1) {
        $galat['nomor_identitas'] = 'NIM harus 10 digit angka sesuai pola SI Undiksha (contoh: 2415091001).';
    }
    if (preg_match('/^(08|628)\d{8,12}$/', $wa_digits) !== 1) {
        $galat['no_wa'] = 'Masukkan nomor WhatsApp aktif yang valid (contoh: 081234567890).';
    }

    if ($galat !== []) {
        $_SESSION['old_lupa'] = ['surel' => $surel, 'nomor_identitas' => $nim, 'no_wa' => $no_wa_raw];
        $_SESSION['galat_lupa'] = $galat;
        alihkan('lupa_sandi.php');
    }

    $no_wa_norm = str_starts_with($wa_digits, '0') ? '62' . substr($wa_digits, 1) : $wa_digits;

    $akun = db_one(
        $koneksi,
        "SELECT id_pengguna, nama_lengkap FROM pengguna WHERE surel = ? AND nomor_identitas = ? AND peran = 'mahasiswa' LIMIT 1",
        'ss',
        [$surel, $nim]
    );

    if (!$akun) {
        $_SESSION['old_lupa'] = ['surel' => $surel, 'nomor_identitas' => $nim, 'no_wa' => $no_wa_raw];
        set_flash('error', 'Kombinasi surel dan NIM mahasiswa terdaftar tidak ditemukan.');
        alihkan('lupa_sandi.php');
    }

    $id_pengguna = (int) $akun['id_pengguna'];
    $menunggu = db_one(
        $koneksi,
        "SELECT id_reset FROM permintaan_reset_sandi WHERE id_pengguna = ? AND status = 'menunggu' LIMIT 1",
        'i',
        [$id_pengguna]
    );

    if ($menunggu) {
        $stmt = db_query(
            $koneksi,
            'UPDATE permintaan_reset_sandi SET no_wa = ?, dibuat_pada = NOW() WHERE id_reset = ?',
            'si',
            [$no_wa_norm, (int) $menunggu['id_reset']]
        );
        $stmt->close();
    } else {
        $stmt = db_query(
            $koneksi,
            "INSERT INTO permintaan_reset_sandi (id_pengguna, surel, nomor_identitas, no_wa, status) VALUES (?, ?, ?, ?, 'menunggu')",
            'isss',
            [$id_pengguna, $surel, $nim, $no_wa_norm]
        );
        $stmt->close();
    }

    $_SESSION['old_masuk_surel'] = $surel;
    set_flash('sukses', 'Permintaan reset kata sandi telah dikirim ke Superadmin. Tunggu kata sandi default sementara melalui WhatsApp aktif Anda, lalu perbarui kata sandi di menu Profil setelah masuk.');
    alihkan('masuk.php');
}

$judul_halaman = 'Ajukan Reset Kata Sandi';
$flash = ambil_flash();
$lama = $_SESSION['old_lupa'] ?? [];
$galat = $_SESSION['galat_lupa'] ?? [];
unset($_SESSION['old_lupa'], $_SESSION['galat_lupa']);

require __DIR__ . '/komponen/kepala.php';
require __DIR__ . '/komponen/panel_auth.php';
?>
    <div class="auth-card">
      <h1>Lupa Kata Sandi</h1>
      <p class="auth-card-sub">Ajukan reset kata sandi untuk diverifikasi Superadmin. Kata sandi default sementara akan dikirim ke WhatsApp aktif Anda.</p>

      <?php if ($flash): ?>
        <div class="alert <?= $flash['tipe'] === 'sukses' ? 'alert-success' : 'alert-danger' ?>" role="alert" style="margin-bottom: 16px;">
          <span class="alert-text"><?= e($flash['pesan']) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(rurl('lupa_sandi.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="field">
          <label for="reset-surel">Surel Terdaftar <span class="req" aria-hidden="true">*</span></label>
          <input type="email" id="reset-surel" name="surel" class="input<?= !empty($galat['surel']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['surel'] ?? '')) ?>" maxlength="150" placeholder="nama@student.undiksha.ac.id" autocomplete="email" required>
          <?php if (!empty($galat['surel'])): ?><span class="field-error"><?= e($galat['surel']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reset-nim">NIM Terdaftar <span class="req" aria-hidden="true">*</span></label>
          <input type="text" id="reset-nim" name="nomor_identitas" class="input tabular<?= !empty($galat['nomor_identitas']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['nomor_identitas'] ?? '')) ?>" maxlength="10" minlength="10" inputmode="numeric" pattern="[0-9]{2}15091[0-9]{3}" placeholder="Contoh: 2415091001" required>
          <?php if (!empty($galat['nomor_identitas'])): ?><span class="field-error"><?= e($galat['nomor_identitas']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="reset-wa">Nomor WhatsApp Aktif <span class="req" aria-hidden="true">*</span></label>
          <input type="tel" id="reset-wa" name="no_wa" class="input tabular<?= !empty($galat['no_wa']) ? ' is-invalid' : '' ?>" value="<?= e((string) ($lama['no_wa'] ?? '')) ?>" maxlength="20" inputmode="tel" placeholder="Contoh: 081234567890" required>
          <span class="field-hint">Kata sandi default sementara akan dikirimkan Superadmin ke nomor WA ini.</span>
          <?php if (!empty($galat['no_wa'])): ?><span class="field-error"><?= e($galat['no_wa']) ?></span><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Ajukan Reset Kata Sandi</button>
      </form>

      <p class="field-hint" style="margin: 14px 0 0; text-align: center;">
        Akun Tim Media yang lupa kata sandi dapat menghubungi administrator prodi.
      </p>
      <p class="field-hint" style="margin: 10px 0 0; text-align: center;">
        Ingat kata sandi? <a href="<?= e(rurl('masuk.php')) ?>" class="link-external">Kembali ke Masuk</a>
      </p>
    </div>
  </main>
</div>
<script src="<?= e(rurl('aset/js/skrip.js')) ?>" defer></script>
</body>
</html>
