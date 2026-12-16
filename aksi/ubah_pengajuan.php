<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('mahasiswa/pengajuan.php');
}

$id_pengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
wajib_csrf('mahasiswa/ubah_pengajuan.php?id=' . $id_pengajuan);

[$data, $galat] = validasi_pengajuan_input($_POST);
if ($galat !== []) {
    $_SESSION['old_ubah_' . $id_pengajuan] = $data;
    $_SESSION['galat_ubah_' . $id_pengajuan] = $galat;
    set_flash('error', 'Perubahan gagal disimpan. Periksa kolom yang masih belum sesuai.');
    alihkan('mahasiswa/ubah_pengajuan.php?id=' . $id_pengajuan);
}

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$lokasi = $data['lokasi'] !== '' ? $data['lokasi'] : null;
$bukti = $data['tautan_bukti'] !== '' ? $data['tautan_bukti'] : null;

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

    $bisa_ubah = ($row['status'] === 'tolak') || ($row['status'] === 'terkirim' && (int) $row['jml_riwayat'] === 0);
    if (!$bisa_ubah) {
        throw new RuntimeException('Status pengajuan sudah berubah dan tidak dapat diubah lagi.');
    }

    $stmt = db_query(
        $koneksi,
        "UPDATE pengajuan
         SET kategori = ?, subkategori = ?, judul = ?, nama_kegiatan = ?, penyelenggara = ?,
             tanggal_kegiatan = ?, lokasi = ?, tingkat_kegiatan = ?, capaian = ?, deskripsi = ?,
             tautan_bukti = ?, status = 'terkirim'
         WHERE id_pengajuan = ? AND id_pengguna = ?",
        'sssssssssssii',
        [
            $data['kategori'],
            $data['subkategori'],
            $data['judul'],
            $data['nama_kegiatan'],
            $data['penyelenggara'],
            $data['tanggal_kegiatan'],
            $lokasi,
            $data['tingkat_kegiatan'],
            $data['capaian'],
            $data['deskripsi'],
            $bukti,
            $id_pengajuan,
            $id_user,
        ]
    );
    $stmt->close();
    $koneksi->commit();

    $pesan = $row['status'] === 'tolak'
        ? 'Perbaikan pengajuan berhasil dikirim ulang dengan status Terkirim.'
        : 'Perubahan pengajuan berhasil disimpan.';
    set_flash('sukses', $pesan);
    alihkan('mahasiswa/detail_pengajuan.php?id=' . $id_pengajuan);
} catch (Throwable $ex) {
    $koneksi->rollback();
    set_flash('error', $ex->getMessage());
    alihkan('mahasiswa/pengajuan.php');
}
