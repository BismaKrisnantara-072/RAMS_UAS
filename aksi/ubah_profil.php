<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('mahasiswa/profil.php');
}

wajib_csrf('mahasiswa/profil.php');

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$jenis = (string) ($_POST['jenis'] ?? '');

if ($jenis === 'info') {
    $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $galat = [];

    if ($nama === '' || strlen($nama) > 150) {
        $galat['nama_lengkap'] = 'Nama lengkap wajib diisi.';
    }

    if ($galat !== []) {
        $_SESSION['old_profil'] = ['nama_lengkap' => $nama];
        $_SESSION['galat_profil'] = $galat;
        set_flash('error', 'Perubahan profil gagal disimpan.');
        alihkan('mahasiswa/profil.php');
    }

    $stmt = db_query($koneksi, 'UPDATE pengguna SET nama_lengkap = ? WHERE id_pengguna = ?', 'si', [$nama, $id_user]);
    $stmt->close();

    $_SESSION['pengguna']['nama_lengkap'] = $nama;
    set_flash('sukses', 'Profil berhasil diperbarui.');
    alihkan('mahasiswa/profil.php');
}

if ($jenis === 'sandi') {
    $lama = (string) ($_POST['sandi_lama'] ?? '');
    $baru = (string) ($_POST['sandi_baru'] ?? '');
    $konf = (string) ($_POST['konfirmasi_sandi'] ?? '');
    $galat = [];

    $row = db_one($koneksi, 'SELECT kata_sandi FROM pengguna WHERE id_pengguna = ? LIMIT 1', 'i', [$id_user]);
    if (!$row || !password_verify($lama, $row['kata_sandi'])) {
        $galat['sandi_lama'] = 'Kata sandi saat ini tidak sesuai.';
    }
    if (strlen($baru) < 8) {
        $galat['sandi_baru'] = 'Kata sandi baru minimal 8 karakter.';
    }
    if ($konf !== $baru) {
        $galat['konfirmasi_sandi'] = 'Konfirmasi kata sandi tidak cocok.';
    }

    if ($galat !== []) {
        $_SESSION['galat_profil'] = $galat;
        set_flash('error', 'Kata sandi gagal diperbarui.');
        alihkan('mahasiswa/profil.php');
    }

    $hash = password_hash($baru, PASSWORD_DEFAULT);
    $stmt = db_query($koneksi, 'UPDATE pengguna SET kata_sandi = ? WHERE id_pengguna = ?', 'si', [$hash, $id_user]);
    $stmt->close();

    $stmt_reset = db_query($koneksi, "UPDATE permintaan_reset_sandi SET sandi_sementara = NULL WHERE id_pengguna = ? AND status = 'selesai'", 'i', [$id_user]);
    $stmt_reset->close();

    set_flash('sukses', 'Kata sandi berhasil diperbarui.');
    alihkan('mahasiswa/profil.php');
}

alihkan('mahasiswa/profil.php');
