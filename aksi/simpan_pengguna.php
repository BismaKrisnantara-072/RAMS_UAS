<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('media/pengguna.php');
}

wajib_csrf('media/pengguna.php');

$nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
$nip = trim((string) ($_POST['nomor_identitas'] ?? ''));
$surel = strtolower(trim((string) ($_POST['surel'] ?? '')));
$sandi = (string) ($_POST['kata_sandi'] ?? '');

$galat = [];
if ($nama === '' || strlen($nama) > 150) {
    $galat['nama_lengkap'] = 'Nama lengkap wajib diisi.';
}
if (strlen($nip) > 30) {
    $galat['nomor_identitas'] = 'Nomor identitas maksimal 30 karakter.';
}
if ($surel === '' || strlen($surel) > 150 || filter_var($surel, FILTER_VALIDATE_EMAIL) === false) {
    $galat['surel'] = 'Masukkan alamat surel yang valid.';
}
if (strlen($sandi) < 8) {
    $galat['kata_sandi'] = 'Kata sandi minimal 8 karakter.';
}

if ($galat === []) {
    if ($nip !== '') {
        $cekNip = db_one($koneksi, 'SELECT id_pengguna FROM pengguna WHERE nomor_identitas = ? LIMIT 1', 's', [$nip]);
        if ($cekNip) {
            $galat['nomor_identitas'] = 'Nomor identitas ini sudah terdaftar.';
        }
    }
    $cekSurel = db_one($koneksi, 'SELECT id_pengguna FROM pengguna WHERE surel = ? LIMIT 1', 's', [$surel]);
    if ($cekSurel) {
        $galat['surel'] = 'Surel ini sudah terdaftar.';
    }
}

if ($galat !== []) {
    $_SESSION['old_pengguna'] = [
        'nama_lengkap' => $nama,
        'nomor_identitas' => $nip,
        'surel' => $surel,
    ];
    $_SESSION['galat_pengguna'] = $galat;
    set_flash('error', 'Akun Tim Media gagal dibuat. Periksa isian formulir.');
    alihkan('media/pengguna.php');
}

$hash = password_hash($sandi, PASSWORD_DEFAULT);
$identitas = $nip !== '' ? $nip : null;

$stmt = db_query(
    $koneksi,
    "INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, 'media')",
    'ssss',
    [$nama, $identitas, $surel, $hash]
);
$stmt->close();

set_flash('sukses', 'Akun Tim Media baru berhasil ditambahkan.');
alihkan('media/pengguna.php');
