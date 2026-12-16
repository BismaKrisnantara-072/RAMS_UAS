<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('daftar.php');
}

wajib_csrf('daftar.php');

$nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
$nim = trim((string) ($_POST['nomor_identitas'] ?? ''));
$surel = strtolower(trim((string) ($_POST['surel'] ?? '')));
$sandi = (string) ($_POST['kata_sandi'] ?? '');
$konf = (string) ($_POST['konfirmasi_sandi'] ?? '');

$galat = [];
if ($nama === '' || strlen($nama) > 150) {
    $galat['nama_lengkap'] = 'Nama lengkap wajib diisi.';
}
if (preg_match('/^\d{2}15091\d{3}$/', $nim) !== 1) {
    $galat['nomor_identitas'] = 'NIM harus 10 digit angka sesuai pola SI Undiksha (contoh: 2415091001).';
}
if ($surel === '' || strlen($surel) > 150 || filter_var($surel, FILTER_VALIDATE_EMAIL) === false || preg_match('/^[a-z0-9._%+-]+@student\.undiksha\.ac\.id$/', $surel) !== 1) {
    $galat['surel'] = 'Surel mahasiswa wajib menggunakan domain @student.undiksha.ac.id.';
}
if (strlen($sandi) < 8) {
    $galat['kata_sandi'] = 'Kata sandi minimal 8 karakter.';
}
if ($konf !== $sandi) {
    $galat['konfirmasi_sandi'] = 'Konfirmasi kata sandi tidak cocok.';
}

if ($galat === []) {
    $cekNim = db_one($koneksi, 'SELECT id_pengguna FROM pengguna WHERE nomor_identitas = ? LIMIT 1', 's', [$nim]);
    if ($cekNim) {
        $galat['nomor_identitas'] = 'NIM ini sudah terdaftar.';
    }
    $cekSurel = db_one($koneksi, 'SELECT id_pengguna FROM pengguna WHERE surel = ? LIMIT 1', 's', [$surel]);
    if ($cekSurel) {
        $galat['surel'] = 'Surel ini sudah terdaftar.';
    }
}

if ($galat !== []) {
    $_SESSION['old_daftar'] = [
        'nama_lengkap' => $nama,
        'nomor_identitas' => $nim,
        'surel' => $surel,
    ];
    $_SESSION['galat_daftar'] = $galat;
    set_flash('error', 'Registrasi gagal. Periksa kembali isian formulir Anda.');
    alihkan('daftar.php');
}

$hash = password_hash($sandi, PASSWORD_DEFAULT);
// Aturan bisnis #1: registrasi publik selalu menghasilkan peran 'mahasiswa'
$stmt = db_query(
    $koneksi,
    "INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, 'mahasiswa')",
    'ssss',
    [$nama, $nim, $surel, $hash]
);
$stmt->close();

set_flash('sukses', 'Registrasi berhasil. Silakan masuk menggunakan akun yang baru dibuat.');
alihkan('masuk.php');
