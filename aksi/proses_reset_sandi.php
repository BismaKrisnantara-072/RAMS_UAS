<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('media/reset_sandi.php');
}

wajib_csrf('media/reset_sandi.php');

$id_reset = (int) ($_POST['id_reset'] ?? 0);
$aksi = (string) ($_POST['aksi'] ?? '');
$id_admin = (int) pengguna_saat_ini()['id_pengguna'];

if ($id_reset <= 0 || !in_array($aksi, ['terbitkan', 'tolak'], true)) {
    set_flash('error', 'Permintaan reset kata sandi tidak valid.');
    alihkan('media/reset_sandi.php');
}

$permintaan = db_one(
    $koneksi,
    "SELECT id_reset, id_pengguna, surel FROM permintaan_reset_sandi WHERE id_reset = ? AND status = 'menunggu' LIMIT 1",
    'i',
    [$id_reset]
);

if (!$permintaan) {
    set_flash('error', 'Permintaan tidak ditemukan atau sudah diproses.');
    alihkan('media/reset_sandi.php');
}

if ($aksi === 'terbitkan') {
    $karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $acak = '';
    for ($i = 0; $i < 4; $i++) {
        $acak .= $karakter[random_int(0, strlen($karakter) - 1)];
    }
    $sandi_temp = 'RAMS-' . $acak;
    $hash = password_hash($sandi_temp, PASSWORD_DEFAULT);

    $stmt_u = db_query(
        $koneksi,
        'UPDATE pengguna SET kata_sandi = ? WHERE id_pengguna = ?',
        'si',
        [$hash, (int) $permintaan['id_pengguna']]
    );
    $stmt_u->close();

    $stmt_r = db_query(
        $koneksi,
        "UPDATE permintaan_reset_sandi SET status = 'selesai', sandi_sementara = ?, diproses_pada = NOW(), diproses_oleh = ? WHERE id_reset = ?",
        'sii',
        [$sandi_temp, $id_admin, $id_reset]
    );
    $stmt_r->close();

    set_flash('sukses', 'Kata sandi sementara diterbitkan (' . $sandi_temp . '). Kirimkan ke WhatsApp mahasiswa terkait.');
    alihkan('media/reset_sandi.php');
}

$stmt_t = db_query(
    $koneksi,
    "UPDATE permintaan_reset_sandi SET status = 'ditolak', sandi_sementara = NULL, diproses_pada = NOW(), diproses_oleh = ? WHERE id_reset = ?",
    'ii',
    [$id_admin, $id_reset]
);
$stmt_t->close();

set_flash('info', 'Permintaan reset kata sandi ditolak.');
alihkan('media/reset_sandi.php');
