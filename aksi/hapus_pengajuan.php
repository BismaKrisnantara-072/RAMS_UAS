<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('mahasiswa/pengajuan.php');
}

wajib_csrf('mahasiswa/pengajuan.php');

$id_pengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
$id_user = (int) pengguna_saat_ini()['id_pengguna'];

$koneksi->begin_transaction();
try {
    $row = db_one(
        $koneksi,
        'SELECT p.status,
                (SELECT COUNT(*) FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan) AS jml_riwayat
         FROM pengajuan p
         WHERE p.id_pengajuan = ? AND p.id_pengguna = ?
         FOR UPDATE',
        'ii',
        [$id_pengajuan, $id_user]
    );

    if (!$row) {
        throw new RuntimeException('Data pengajuan tidak ditemukan.');
    }
    if ($row['status'] !== 'terkirim' || (int) $row['jml_riwayat'] > 0) {
        throw new RuntimeException('Hanya pengajuan berstatus Terkirim tanpa riwayat keputusan yang dapat dihapus.');
    }

    $stmt = db_query($koneksi, 'DELETE FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?', 'ii', [$id_pengajuan, $id_user]);
    $stmt->close();
    $koneksi->commit();

    set_flash('sukses', 'Pengajuan berhasil dihapus.');
} catch (Throwable $ex) {
    $koneksi->rollback();
    set_flash('error', $ex->getMessage());
}

alihkan('mahasiswa/pengajuan.php');
