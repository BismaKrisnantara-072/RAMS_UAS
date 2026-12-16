<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$id_pengajuan = (int) ($_GET['id'] ?? 0);

$data = db_one(
    $koneksi,
    'SELECT p.*,
            (SELECT COUNT(*) FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan) AS jml_riwayat,
            (SELECT rv.catatan FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan AND rv.keputusan = "tolak" ORDER BY rv.diperiksa_pada DESC, rv.id_verifikasi DESC LIMIT 1) AS catatan_tolak
     FROM pengajuan p
     WHERE p.id_pengajuan = ? AND p.id_pengguna = ?
     LIMIT 1',
    'ii',
    [$id_pengajuan, $id_user]
);

if (!$data) {
    set_flash('error', 'Data pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}

$bisa_ubah = ($data['status'] === 'tolak') || ($data['status'] === 'terkirim' && (int) $data['jml_riwayat'] === 0);
if (!$bisa_ubah) {
    set_flash('error', 'Pengajuan ini tidak dapat diubah karena sudah diproses atau berstatus Terbit.');
    alihkan('mahasiswa/detail_pengajuan.php?id=' . $id_pengajuan);
}

$nilai = $_SESSION['old_ubah_' . $id_pengajuan] ?? $data;
$galat = $_SESSION['galat_ubah_' . $id_pengajuan] ?? [];
unset($_SESSION['old_ubah_' . $id_pengajuan], $_SESSION['galat_ubah_' . $id_pengajuan]);

$action_url = 'aksi/ubah_pengajuan.php';
$tombol_submit = $data['status'] === 'tolak' ? 'Kirim Ulang Pengajuan' : 'Simpan Perubahan';

$judul_halaman = $data['status'] === 'tolak' ? 'Perbaiki Pengajuan Prestasi' : 'Ubah Pengajuan Prestasi';
$subjudul_halaman = $data['status'] === 'tolak' ? 'Perbaiki catatan penolakan lalu kirim ulang ke Tim Media' : 'Perbarui data pengajuan sebelum diperiksa Tim Media';
$menu_aktif = 'pengajuan';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<?php if ($data['status'] === 'tolak' && !empty($data['catatan_tolak'])): ?>
  <div class="alert alert-danger form-wrap" role="region" aria-label="Catatan Penolakan Tim Media">
    <div>
      <span class="alert-title">Alasan Penolakan Tim Media</span>
      <span class="alert-text"><?= e($data['catatan_tolak']) ?></span>
    </div>
  </div>
<?php endif; ?>

<div class="card form-wrap">
  <?php require __DIR__ . '/../komponen/form_pengajuan.php'; ?>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
