<?php
declare(strict_types=1);

require_once __DIR__ . '/../konfigurasi/basis_data.php';

if (empty($_SESSION['pengguna']['id_pengguna'])) {
    $skrip = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($skrip === 'tambah_pengajuan.php') {
        $_SESSION['tujuan_setelah_masuk'] = 'mahasiswa/tambah_pengajuan.php';
        set_flash('info', 'Silakan masuk terlebih dahulu untuk mengajukan prestasi mahasiswa.');
    } else {
        set_flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
    }
    alihkan('masuk.php');
}

function pengguna_saat_ini(): array
{
    return $_SESSION['pengguna'];
}

function wajib_mahasiswa(): void
{
    if (($_SESSION['pengguna']['peran'] ?? '') !== 'mahasiswa') {
        set_flash('error', 'Halaman ini khusus untuk peran Mahasiswa.');
        alihkan('media/dasbor.php');
    }
}
