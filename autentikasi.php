<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('masuk.php');
}

wajib_csrf('masuk.php');

$surel = strtolower(trim((string) ($_POST['surel'] ?? '')));
$sandi = (string) ($_POST['kata_sandi'] ?? '');
$_SESSION['old_masuk_surel'] = $surel;

if ($surel === '' || $sandi === '') {
    set_flash('error', 'Surel dan kata sandi wajib diisi.');
    alihkan('masuk.php');
}

$pengguna = db_one(
    $koneksi,
    'SELECT id_pengguna, nama_lengkap, nomor_identitas, surel, kata_sandi, peran FROM pengguna WHERE surel = ? LIMIT 1',
    's',
    [$surel]
);

if (!$pengguna || !password_verify($sandi, $pengguna['kata_sandi'])) {
    set_flash('error', 'Surel atau kata sandi tidak sesuai.');
    alihkan('masuk.php');
}

unset($_SESSION['old_masuk_surel']);
session_regenerate_id(true);
$_SESSION['pengguna'] = [
    'id_pengguna' => (int) $pengguna['id_pengguna'],
    'nama_lengkap' => $pengguna['nama_lengkap'],
    'nomor_identitas' => $pengguna['nomor_identitas'],
    'surel' => $pengguna['surel'],
    'peran' => $pengguna['peran'],
];

$tujuan = (string) ($_SESSION['tujuan_setelah_masuk'] ?? '');
unset($_SESSION['tujuan_setelah_masuk']);

if ($pengguna['peran'] === 'mahasiswa' && $tujuan === 'mahasiswa/tambah_pengajuan.php') {
    alihkan('mahasiswa/tambah_pengajuan.php');
}

alihkan($pengguna['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
