<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('mahasiswa/tambah_pengajuan.php');
}

wajib_csrf('mahasiswa/tambah_pengajuan.php');

[$data, $galat] = validasi_pengajuan_input($_POST);
if ($galat !== []) {
    $_SESSION['old_pengajuan'] = $data;
    $_SESSION['galat_pengajuan'] = $galat;
    set_flash('error', 'Pengajuan gagal disimpan. Periksa kolom yang ditandai.');
    alihkan('mahasiswa/tambah_pengajuan.php');
}

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$lokasi = $data['lokasi'] !== '' ? $data['lokasi'] : null;
$bukti = $data['tautan_bukti'] !== '' ? $data['tautan_bukti'] : null;

$stmt = db_query(
    $koneksi,
    "INSERT INTO pengajuan
     (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara, tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'terkirim')",
    'isssssssssss',
    [
        $id_user,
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
    ]
);
$stmt->close();

set_flash('sukses', 'Pengajuan prestasi berhasil dikirim dan menunggu pemeriksaan Tim Media.');
alihkan('mahasiswa/pengajuan.php');
