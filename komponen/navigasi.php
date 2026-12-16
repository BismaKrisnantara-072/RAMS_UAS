<?php
declare(strict_types=1);

$nav_pengguna = pengguna_saat_ini();
$nav_peran = $nav_pengguna['peran'] ?? 'mahasiswa';
$menu_aktif = $menu_aktif ?? '';
$judul_halaman = $judul_halaman ?? 'RAMS';
$subjudul_halaman = $subjudul_halaman ?? '';
$nav_flash = ambil_flash();

if ($nav_peran === 'media') {
    $nav_cnt_row = db_one($koneksi, 'SELECT COUNT(*) AS jml FROM pengajuan WHERE status = "terkirim"');
    $nav_jml_badge = (int) ($nav_cnt_row['jml'] ?? 0);
    $nav_reset_row = db_one($koneksi, 'SELECT COUNT(*) AS jml FROM permintaan_reset_sandi WHERE status = "menunggu"');
    $nav_jml_reset = (int) ($nav_reset_row['jml'] ?? 0);
    $nav_daftar = [
        ['kunci' => 'dasbor', 'label' => 'Dasbor', 'tautan' => 'media/dasbor.php', 'ikon' => '<rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect>'],
        ['kunci' => 'pengajuan', 'label' => 'Daftar Pengajuan', 'tautan' => 'media/pengajuan.php', 'badge' => $nav_jml_badge, 'ikon' => '<path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>'],
        ['kunci' => 'publikasi', 'label' => 'Publikasi', 'tautan' => 'media/publikasi.php', 'ikon' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line>'],
        ['kunci' => 'laporan', 'label' => 'Rekapitulasi', 'tautan' => 'media/laporan.php', 'ikon' => '<path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path>'],
        ['kunci' => 'pengguna', 'label' => 'Pengguna', 'tautan' => 'media/pengguna.php', 'ikon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>'],
        ['kunci' => 'reset_sandi', 'label' => 'Reset Sandi', 'tautan' => 'media/reset_sandi.php', 'badge' => $nav_jml_reset, 'ikon' => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>'],
    ];
} else {
    $nav_cnt_row = db_one($koneksi, 'SELECT COUNT(*) AS jml FROM pengajuan WHERE id_pengguna = ? AND status = "tolak"', 'i', [(int) ($nav_pengguna['id_pengguna'] ?? 0)]);
    $nav_jml_badge = (int) ($nav_cnt_row['jml'] ?? 0);
    $nav_daftar = [
        ['kunci' => 'dasbor', 'label' => 'Dasbor', 'tautan' => 'mahasiswa/dasbor.php', 'ikon' => '<rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect>'],
        ['kunci' => 'pengajuan', 'label' => 'Pengajuan Saya', 'tautan' => 'mahasiswa/pengajuan.php', 'badge' => $nav_jml_badge, 'ikon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line>'],
        ['kunci' => 'tambah', 'label' => 'Ajukan Prestasi', 'tautan' => 'mahasiswa/tambah_pengajuan.php', 'ikon' => '<path d="M12 5v14M5 12h14"></path>'],
        ['kunci' => 'profil', 'label' => 'Profil Saya', 'tautan' => 'mahasiswa/profil.php', 'ikon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>'],
    ];
}
?>
<div class="app-shell">
  <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

  <aside id="app-sidebar" class="sidebar" aria-label="Navigasi Utama">
    <div>
      <div class="sidebar-header">
        <a href="<?= e(rurl('index.php')) ?>" class="brand-lockup" style="text-decoration: none;">
          <img src="<?= e(rurl('aset/img/logo-si.png')) ?>" alt="Logo Sistem Informasi Undiksha" width="38" height="38" class="brand-logo">
          <div>
            <span class="brand-title">RAMS</span>
            <span class="brand-sub">SI Undiksha</span>
          </div>
        </a>
        <button type="button" id="sidebar-close" class="sidebar-close" aria-label="Tutup menu navigasi">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M18 6L6 18M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <div class="user-summary">
        <span class="avatar-monogram avatar-monogram--sm" aria-hidden="true"><?= e(inisial_nama((string) ($nav_pengguna['nama_lengkap'] ?? 'SI'))) ?></span>
        <div style="min-width: 0;">
          <span class="user-name"><?= e($nav_pengguna['nama_lengkap']) ?></span>
          <span class="user-meta tabular"><?= !empty($nav_pengguna['nomor_identitas']) ? 'NIM ' . e($nav_pengguna['nomor_identitas']) : 'Pengelola Publikasi Prodi' ?></span>
        </div>
      </div>

      <span class="role-label">Peran: <?= $nav_peran === 'media' ? 'Tim Media' : 'Mahasiswa' ?></span>

      <nav aria-label="Menu Aplikasi">
        <ul class="nav-list">
          <?php foreach ($nav_daftar as $nav_item): ?>
            <li>
              <a href="<?= e(rurl($nav_item['tautan'])) ?>" class="nav-link"<?= $menu_aktif === $nav_item['kunci'] ? ' aria-current="page"' : '' ?>>
                <span class="nav-link-main">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><?= $nav_item['ikon'] ?></svg>
                  <span><?= e($nav_item['label']) ?></span>
                </span>
                <?php if (isset($nav_item['badge']) && $nav_item['badge'] > 0): ?>
                  <span class="nav-badge tabular"><?= (int) $nav_item['badge'] ?></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>

    <div class="sidebar-footer">
      <a href="<?= e(rurl('index.php')) ?>" class="nav-link">
        <span class="nav-link-main">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          <span>Beranda Publik</span>
        </span>
      </a>
      <a href="<?= e(rurl('keluar.php')) ?>" class="nav-link">
        <span class="nav-link-main">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
          <span>Keluar</span>
        </span>
      </a>
    </div>
  </aside>

  <div class="app-main">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" id="menu-toggle" class="menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="app-sidebar">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
        <div>
          <h1 class="page-title"><?= e($judul_halaman) ?></h1>
          <?php if ($subjudul_halaman !== ''): ?>
            <p class="page-subtitle"><?= e($subjudul_halaman) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($aksi_atas) && is_array($aksi_atas)): ?>
        <div class="topbar-actions">
          <a href="<?= e(rurl($aksi_atas['tautan'])) ?>" class="btn btn-primary btn-sm"><?= e($aksi_atas['label']) ?></a>
        </div>
      <?php endif; ?>
    </header>

    <main id="konten-utama" class="workspace">
      <?php if ($nav_flash): ?>
        <?php
        $nav_kelas = 'alert-info';
        if ($nav_flash['tipe'] === 'sukses') {
            $nav_kelas = 'alert-success';
        } elseif ($nav_flash['tipe'] === 'error') {
            $nav_kelas = 'alert-danger';
        }
        ?>
        <div class="alert <?= $nav_kelas ?> no-print" role="status">
          <span class="alert-text"><?= e($nav_flash['pesan']) ?></span>
        </div>
      <?php endif; ?>
