<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('media/pengajuan.php');
}

$id_pengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
wajib_csrf('media/detail_pengajuan.php?id=' . $id_pengajuan);

$catatan = trim((string) ($_POST['catatan'] ?? ''));
if ($catatan === '') {
    set_flash('error', 'Alasan penolakan wajib diisi.');
    alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
}

$id_pemeriksa = (int) pengguna_saat_ini()['id_pengguna'];

$koneksi->begin_transaction();
try {
    $row = db_one($koneksi, 'SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE', 'i', [$id_pengajuan]);
    if (!$row) {
        throw new RuntimeException('Data pengajuan tidak ditemukan.');
    }
    if ($row['status'] !== 'terkirim') {
        throw new RuntimeException('Hanya pengajuan berstatus Terkirim yang dapat ditolak.');
    }

    $stmtUpd = db_query($koneksi, "UPDATE pengajuan SET status = 'tolak' WHERE id_pengajuan = ?", 'i', [$id_pengajuan]);
    $stmtUpd->close();

    $stmtLog = db_query(
        $koneksi,
        "INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES (?, ?, 'tolak', ?)",
        'iis',
        [$id_pengajuan, $id_pemeriksa, $catatan]
    );
    $stmtLog->close();

    $koneksi->commit();
    set_flash('sukses', 'Pengajuan ditolak dan alasan penolakan telah dicatat.');
} catch (Throwable $ex) {
    $koneksi->rollback();
    set_flash('error', $ex->getMessage());
}

alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
