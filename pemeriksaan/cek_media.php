<?php
declare(strict_types=1);

require_once __DIR__ . '/cek_autentikasi.php';

if (($_SESSION['pengguna']['peran'] ?? '') !== 'media') {
    set_flash('error', 'Akses ditolak. Halaman ini khusus untuk Tim Media.');
    alihkan('mahasiswa/dasbor.php');
}
