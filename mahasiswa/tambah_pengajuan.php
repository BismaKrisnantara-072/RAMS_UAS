<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$nilai = $_SESSION['old_pengajuan'] ?? [];
$galat = $_SESSION['galat_pengajuan'] ?? [];
unset($_SESSION['old_pengajuan'], $_SESSION['galat_pengajuan']);

$action_url = 'aksi/simpan_pengajuan.php';
$tombol_submit = 'Kirim Pengajuan';
$id_pengajuan = 0;

$judul_halaman = 'Ajukan Prestasi Baru';
$subjudul_halaman = 'Lengkapi data prestasi akademik atau nonakademik untuk diperiksa Tim Media';
$menu_aktif = 'tambah';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="card form-wrap">
  <?php require __DIR__ . '/../komponen/form_pengajuan.php'; ?>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
