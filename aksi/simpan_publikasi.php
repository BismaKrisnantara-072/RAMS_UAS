<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('media/pengajuan.php');
}

$id_pengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
wajib_csrf('media/detail_pengajuan.php?id=' . $id_pengajuan);

$media = trim((string) ($_POST['media_publikasi'] ?? ''));
$url = trim((string) ($_POST['tautan_publikasi'] ?? ''));
$tanggal = trim((string) ($_POST['diterbitkan_pada'] ?? ''));

if (!array_key_exists($media, MEDIA_LABEL)) {
    set_flash('error', 'Pilih media publikasi yang valid.');
    alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
}
if (!url_http_valid($url)) {
    set_flash('error', 'Masukkan URL publikasi valid diawali http:// atau https://.');
    alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
}
if (!tanggal_valid($tanggal)) {
    set_flash('error', 'Masukkan tanggal publikasi yang valid.');
    alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
}

$id_penerbit = (int) pengguna_saat_ini()['id_pengguna'];
$waktu_terbit = $tanggal . ' ' . date('H:i:s');

$koneksi->begin_transaction();
try {
    $row = db_one($koneksi, 'SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE', 'i', [$id_pengajuan]);
    if (!$row) {
        throw new RuntimeException('Data pengajuan tidak ditemukan.');
    }
    if (!in_array($row['status'], ['terkirim', 'terbit'], true)) {
        throw new RuntimeException('Pengajuan berstatus Tolak tidak dapat dipublikasikan sebelum diperbaiki mahasiswa.');
    }

    $stmtPub = db_query(
        $koneksi,
        'INSERT INTO publikasi (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada) VALUES (?, ?, ?, ?, ?)',
        'iisss',
        [$id_pengajuan, $id_penerbit, $media, $url, $waktu_terbit]
    );
    $stmtPub->close();

    if ($row['status'] === 'terkirim') {
        $stmtUpd = db_query($koneksi, "UPDATE pengajuan SET status = 'terbit' WHERE id_pengajuan = ?", 'i', [$id_pengajuan]);
        $stmtUpd->close();

        $catatan = 'Dipublikasikan melalui ' . MEDIA_LABEL[$media] . '.';
        $stmtLog = db_query(
            $koneksi,
            "INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES (?, ?, 'terbit', ?)",
            'iis',
            [$id_pengajuan, $id_penerbit, $catatan]
        );
        $stmtLog->close();
    }

    $koneksi->commit();
    set_flash('sukses', $row['status'] === 'terkirim' ? 'Publikasi dicatat dan status berubah menjadi Terbit.' : 'Tautan publikasi tambahan berhasil disimpan.');
} catch (Throwable $ex) {
    $koneksi->rollback();
    set_flash('error', $ex->getMessage());
}

alihkan('media/detail_pengajuan.php?id=' . $id_pengajuan);
