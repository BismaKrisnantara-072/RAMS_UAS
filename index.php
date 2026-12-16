<?php
declare(strict_types=1);

require_once __DIR__ . '/konfigurasi/basis_data.php';

$pengguna_aktif = $_SESSION['pengguna'] ?? null;
$sudah_masuk = !empty($pengguna_aktif['peran']);
$dasbor_url = ($pengguna_aktif['peran'] ?? '') === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php';
$ajukan_url = ($sudah_masuk && ($pengguna_aktif['peran'] ?? '') === 'media') ? 'media/pengajuan.php' : 'mahasiswa/tambah_pengajuan.php';

$daftar_terbit = db_all(
    $koneksi,
    'SELECT p.id_pengajuan, p.kategori, p.subkategori, p.judul, p.nama_kegiatan,
            p.penyelenggara, p.tanggal_kegiatan, p.lokasi, p.tingkat_kegiatan,
            p.capaian, p.deskripsi, u.nama_lengkap, u.nomor_identitas,
            (SELECT pb.media_publikasi FROM publikasi pb WHERE pb.id_pengajuan = p.id_pengajuan ORDER BY (pb.media_publikasi = "instagram") DESC, pb.diterbitkan_pada ASC, pb.id_publikasi ASC LIMIT 1) AS kanal_utama,
            (SELECT pb.tautan_publikasi FROM publikasi pb WHERE pb.id_pengajuan = p.id_pengajuan ORDER BY (pb.media_publikasi = "instagram") DESC, pb.diterbitkan_pada ASC, pb.id_publikasi ASC LIMIT 1) AS url_publikasi
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.status = "terbit"
     ORDER BY p.tanggal_kegiatan DESC, p.id_pengajuan DESC
     LIMIT 24'
);

function foto_arsip_terbit(array $item, array &$terpakai): array
{
    $lomba = [
        'Dgu7SNtpN4U' => [
            'file' => 'aset/img/ig-prestasi-iyeea.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman Top 30 Finalis IYEEA 2026 Nyoman Adi Arya Subakti dan Kadek Wahyu Alpha Kusuma Putra',
            'default_url' => 'https://www.instagram.com/p/Dgu7SNtpN4U/',
            'kata' => ['iyeea'],
        ],
        'DgplNBPpllI' => [
            'file' => 'aset/img/ig-prestasi-yesc-tech.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman Gold Medal YESC 2026 Bidang Penelitian Teknologi Luh Indah Sri Puspa Dewi dan Putu Bagus Raditya Wedananta',
            'default_url' => 'https://www.instagram.com/p/DgplNBPpllI/',
            'kata' => ['penelitian teknologi'],
        ],
        'DgkgvUdJPAW' => [
            'file' => 'aset/img/ig-prestasi-yesc.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman Gold Medal YESC 2026 Bidang Penelitian Lingkungan Made Mahestra Wilottama dan tim',
            'default_url' => 'https://www.instagram.com/p/DgkgvUdJPAW/',
            'kata' => ['penelitian lingkungan', 'yesc'],
        ],
        'Dggxj3VpMWJ' => [
            'file' => 'aset/img/ig-prestasi-pena.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman Medali Perunggu Pekan Essay Nasional PENA 3 Ni Luh Putu Terry Maharani Putri dan Putu Githa Kusuma Wardani',
            'default_url' => 'https://www.instagram.com/p/Dggxj3VpMWJ/',
            'kata' => ['pena'],
        ],
        'DgfWa6WJFiJ' => [
            'file' => 'aset/img/ig-prestasi-itcc-ux.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman 5 Besar Nasional Kompetisi UX Design ITCC Udayana 2026 Muhammad Riski Alhamid dan tim',
            'default_url' => 'https://www.instagram.com/p/DgfWa6WJFiJ/',
            'kata' => ['itcc', 'ux design'],
        ],
        'DgcDnz3g1gy' => [
            'file' => 'aset/img/ig-prestasi-bela-negara.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman Juara Harapan 4 Lomba Esai Festival Bela Negara Muhammad Riski Alhamid dan tim',
            'default_url' => 'https://www.instagram.com/p/DgcDnz3g1gy/',
            'kata' => ['bela negara'],
        ],
        'DgaE_-5SbxN' => [
            'file' => 'aset/img/ig-prestasi-gempita.webp',
            'w' => 800,
            'h' => 1000,
            'alt' => 'Poster pengumuman 10 Karya Terbaik Lomba Essay Gempita Nusantara Anak Agung Ratih Hardi Maheswari',
            'default_url' => 'https://www.instagram.com/p/DgaE_-5SbxN/',
            'kata' => ['gempita'],
        ],
    ];

    $url_pub = (string) ($item['url_publikasi'] ?? '');
    foreach ($lomba as $kode => $foto) {
        if ($url_pub !== '' && stripos($url_pub, $kode) !== false) {
            $terpakai[] = $foto['file'];
            return $foto;
        }
    }

    $teks = strtolower($item['judul'] . ' ' . $item['nama_kegiatan'] . ' ' . $item['subkategori']);
    foreach ($lomba as $foto) {
        foreach ($foto['kata'] as $k) {
            if (strpos($teks, $k) !== false && !in_array($foto['file'], $terpakai, true)) {
                $terpakai[] = $foto['file'];
                return $foto;
            }
        }
    }

    foreach ($lomba as $foto) {
        if (!in_array($foto['file'], $terpakai, true)) {
            $terpakai[] = $foto['file'];
            return $foto;
        }
    }

    $nilai = array_values($lomba);
    return $nilai[count($terpakai) % count($nilai)];
}

// 5 kartu lomba #sorotan (100% postingan kompetisi mahasiswa @is_undiksha)
$dek_galeri = [
    [
        'file' => 'aset/img/ig-prestasi-yesc.webp',
        'alt' => 'Poster pengumuman Gold Medal YESC 2026 Bidang Penelitian Lingkungan',
        'kicker' => 'Nasional · Kewirausahaan',
        'judul' => 'Gold Medal YESC 2026 Lingkungan',
        'deskripsi' => 'Made Mahestra Wilottama & tim meraih Gold Medal, Best Presentation, Most Innovative Idea, dan Favorite Poster.',
        'url' => 'https://www.instagram.com/p/DgkgvUdJPAW/',
        'w' => 800,
        'h' => 1000,
    ],
    [
        'file' => 'aset/img/ig-prestasi-iyeea.webp',
        'alt' => 'Poster pengumuman Top 30 Finalist IYEEA 2026 mahasiswa Sistem Informasi',
        'kicker' => 'Nasional · Karya Tulis Ilmiah',
        'judul' => 'Top 30 Finalist IYEEA 2026',
        'deskripsi' => 'Nyoman Adi Arya Subakti & Kadek Wahyu Alpha Kusuma Putra menembus 30 finalis nasional dari 1.000+ tim.',
        'url' => 'https://www.instagram.com/p/Dgu7SNtpN4U/',
        'w' => 800,
        'h' => 1000,
    ],
    [
        'file' => 'aset/img/ig-prestasi-itcc-ux.webp',
        'alt' => 'Poster pengumuman 5 Besar Nasional Kompetisi UX Design ITCC Udayana Tahun 2026',
        'kicker' => 'Nasional · Desain UI/UX',
        'judul' => '5 Besar UX Design ITCC 2026',
        'deskripsi' => 'Muhammad Riski Alhamid, Anak Agung Ratih Hardi Maheswari & Putu Artha Wiguna di ITCC Udayana 2026.',
        'url' => 'https://www.instagram.com/p/DgfWa6WJFiJ/',
        'w' => 800,
        'h' => 1000,
    ],
    [
        'file' => 'aset/img/ig-prestasi-pena.webp',
        'alt' => 'Poster pengumuman Medali Perunggu Pekan Essay Nasional PENA 3',
        'kicker' => 'Nasional · Karya Tulis Ilmiah',
        'judul' => 'Medali Perunggu PENA 3',
        'deskripsi' => 'Ni Luh Putu Terry Maharani Putri & Putu Githa Kusuma Wardani pada Pekan Essay Nasional TEDC Bandung.',
        'url' => 'https://www.instagram.com/p/Dggxj3VpMWJ/',
        'w' => 800,
        'h' => 1000,
    ],
    [
        'file' => 'aset/img/ig-prestasi-yesc-tech.webp',
        'alt' => 'Poster pengumuman Gold Medal YESC 2026 Bidang Penelitian Teknologi',
        'kicker' => 'Nasional · Riset Teknologi',
        'judul' => 'Gold Medal YESC 2026 Teknologi',
        'deskripsi' => 'Luh Indah Sri Puspa Dewi & Putu Bagus Raditya Wedananta meraih Gold Medal & Best Presentation.',
        'url' => 'https://www.instagram.com/p/DgplNBPpllI/',
        'w' => 800,
        'h' => 1000,
    ],
];

$judul_halaman = 'Beranda & Etalase Prestasi';
$deskripsi_halaman = 'Portal resmi pendataan dan etalase publikasi prestasi mahasiswa Program Studi S1 Sistem Informasi Universitas Pendidikan Ganesha.';

require __DIR__ . '/komponen/kepala.php';
?>
<header class="pub-header">
  <div class="pub-container pub-nav-bar">
    <a href="<?= e(rurl('index.php')) ?>" class="pub-brand">
      <img src="<?= e(rurl('aset/img/logo-si.png')) ?>" alt="Logo S1 Sistem Informasi Undiksha" width="40" height="40" class="brand-logo">
      <span>
        <span class="brand-title">RAMS</span>
        <span class="brand-sub">S1 Sistem Informasi Undiksha</span>
      </span>
    </a>

    <nav class="pub-nav-links" aria-label="Navigasi Beranda">
      <a href="#sorotan" class="pub-nav-link">Sorotan Foto</a>
      <a href="#alur" class="pub-nav-link">Alur &amp; Ketentuan</a>
      <a href="#etalase" class="pub-nav-link">Etalase Prestasi</a>
    </nav>

    <div class="pub-nav-actions">
      <?php if ($sudah_masuk): ?>
        <a href="<?= e(rurl($dasbor_url)) ?>" class="btn btn-primary btn-sm">Dasbor Saya</a>
        <a href="<?= e(rurl('keluar.php')) ?>" class="btn btn-secondary btn-sm">Keluar</a>
      <?php else: ?>
        <a href="<?= e(rurl('masuk.php?asal=beranda')) ?>" class="btn btn-primary btn-sm">Masuk</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main id="konten-utama">
  <section class="pub-hero" aria-label="Pengenalan RAMS">
    <img
      src="<?= e(rurl('aset/img/ig-hero-wide.webp')) ?>"
      alt="Delegasi Mahasiswa Sistem Informasi Undiksha bersama mitra akademik di Tokyo"
      width="1440"
      height="820"
      fetchpriority="high"
      class="pub-hero-bg"
    >
    <div class="pub-hero-scrim" aria-hidden="true"></div>

    <div class="pub-container pub-hero-center">
      <span class="pub-kicker">Program Studi S1 Sistem Informasi Undiksha #PrestaSI</span>
      <h1>Rekognisi Resmi <em>Tanpa Batas</em> bagi Prestasi Mahasiswa</h1>
      <p class="pub-hero-lead">
        RAMS menghimpun capaian akademik dan nonakademik mahasiswa Sistem Informasi mulai dari pengajuan mandiri, pemeriksaan Tim Media, hingga etalase publikasi resmi program studi.
      </p>
      <div class="pub-hero-actions">
        <a href="<?= e(rurl($ajukan_url)) ?>" class="btn btn-primary">
          <?= ($sudah_masuk && ($pengguna_aktif['peran'] ?? '') === 'media') ? 'Periksa Pengajuan' : 'Ajukan Prestasi' ?>
        </a>
        <a href="#etalase" class="btn btn-secondary">Telusuri Arsip Terbit</a>
      </div>
    </div>
  </section>

  <section id="sorotan" class="pub-section pub-section--alt" aria-labelledby="judul-sorotan">
    <div class="pub-container">
      <div class="pub-section-head pub-section-head--center" data-reveal style="--i: 0;">
        <span class="pub-eyebrow">Galeri #PrestaSI</span>
        <h2 id="judul-sorotan" class="pub-section-title">Sorotan <em>Dokumentasi Terpilih</em></h2>
        <p class="pub-section-sub">Dokumentasi pencapaian dan partisipasi mahasiswa dalam berbagai kompetisi tingkat nasional. Arahkan kursor untuk ringkasan atau klik kartu ke Instagram.</p>
      </div>

      <div class="deck-stage" data-deck-stage data-reveal style="--i: 1;">
        <?php foreach ($dek_galeri as $g): ?>
          <article
            class="deck-card"
            data-deck-card
            data-deck-title="<?= e($g['judul']) ?>"
          >
            <img src="<?= e(rurl($g['file'])) ?>" alt="<?= e($g['alt']) ?>" width="<?= (int) $g['w'] ?>" height="<?= (int) $g['h'] ?>" loading="lazy">
            <div class="deck-card-scrim" aria-hidden="true"></div>
            <a href="<?= e($g['url']) ?>" target="_blank" rel="noopener noreferrer" class="deck-focus-btn" aria-label="Buka postingan Instagram <?= e($g['judul']) ?>"></a>
            <div class="deck-card-overlay">
              <span class="deck-card-kicker"><?= e($g['kicker']) ?></span>
              <span class="deck-card-title"><?= e($g['judul']) ?></span>
              <span class="deck-card-desc"><?= e($g['deskripsi']) ?></span>
              <div class="deck-card-actions">
                <span class="deck-zoom-btn" aria-hidden="true">Lihat di Instagram &#8599;</span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="alur" class="pub-section" aria-labelledby="judul-alur">
    <div class="pub-container">
      <div class="alur-editorial">
        <div class="alur-intro" data-reveal style="--i: 0;">
          <span class="pub-eyebrow">Alur &amp; Ketentuan</span>
          <h2 id="judul-alur" class="pub-section-title">Cara <em>Mengajukan Prestasi</em></h2>
          <p class="pub-section-sub">
            Laporkan capaian akademik maupun nonakademik untuk diverifikasi dan diterbitkan pada arsip resmi prodi.
          </p>
          <div class="alur-head-actions">
            <a href="<?= e(rurl($ajukan_url)) ?>" class="btn btn-primary">
              <?= ($sudah_masuk && ($pengguna_aktif['peran'] ?? '') === 'media') ? 'Periksa Pengajuan' : 'Ajukan Prestasi' ?>
            </a>
            <?php if (!$sudah_masuk): ?>
              <a href="<?= e(rurl('daftar.php')) ?>" class="btn btn-secondary">Daftar NIM</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="alur-content" data-reveal style="--i: 1;">
          <span class="alur-block-label">Alur Pengajuan</span>
          <ol class="alur-steps-clean">
            <li>
              <span class="alur-step-index tabular" aria-hidden="true">01</span>
              <div>
                <strong>Masuk Akun NIM</strong>
                <span>Login @undiksha.ac.id atau daftar akun mandiri.</span>
              </div>
            </li>
            <li>
              <span class="alur-step-index tabular" aria-hidden="true">02</span>
              <div>
                <strong>Isi Formulir &amp; Tautan Bukti</strong>
                <span>Lengkapi data kegiatan dan URL sertifikat.</span>
              </div>
            </li>
            <li>
              <span class="alur-step-index tabular" aria-hidden="true">03</span>
              <div>
                <strong>Verifikasi Tim Media</strong>
                <span>Pemeriksaan data dan bukti sebelum publikasi.</span>
              </div>
            </li>
            <li>
              <span class="alur-step-index tabular" aria-hidden="true">04</span>
              <div>
                <strong>Terbit di Etalase</strong>
                <span>Prestasi resmi tampil di arsip prodi.</span>
              </div>
            </li>
          </ol>

          <span class="alur-block-label" style="margin-top: 28px;">Ketentuan Pengajuan</span>
          <ul class="ketentuan-clean">
            <li>Khusus mahasiswa aktif S1 Sistem Informasi Undiksha (individu maupun tim).</li>
            <li>Mencakup prestasi Akademik dan Nonakademik, tingkat Institusi hingga Internasional.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section id="etalase" class="pub-section pub-section--alt" aria-labelledby="judul-etalase">
    <div class="pub-container">
      <div class="pub-section-head">
        <div>
          <span class="pub-eyebrow">Arsip Prestasi Mahasiswa</span>
          <h2 id="judul-etalase" class="pub-section-title">Daftar Prestasi <em>Terverifikasi</em></h2>
          <p class="pub-section-sub">Temukan berbagai pencapaian lomba mahasiswa yang telah diverifikasi dan dipublikasikan melalui Instagram resmi program studi.</p>
        </div>
        <span class="row-meta tabular" data-etalase-count aria-live="polite"><?= count($daftar_terbit) ?> prestasi ditampilkan</span>
      </div>

      <?php if ($daftar_terbit === []): ?>
        <div class="state-box">
          <h3>Belum ada prestasi yang diterbitkan</h3>
          <p>Data prestasi akan muncul otomatis di etalase publik setelah diverifikasi Tim Media program studi.</p>
          <a href="<?= e(rurl($sudah_masuk ? $dasbor_url : 'masuk.php')) ?>" class="btn btn-primary"><?= $sudah_masuk ? 'Buka Dasbor' : 'Masuk ke RAMS' ?></a>
        </div>
      <?php else: ?>
        <div class="etalase-toolbar" role="region" aria-label="Saring prestasi terbit">
          <div class="chip-group" role="group" aria-label="Filter kategori dan tingkat">
            <button type="button" class="chip-filter" data-etalase-filter="semua" aria-pressed="true">Semua</button>
            <button type="button" class="chip-filter" data-etalase-filter="akademik" aria-pressed="false">Akademik</button>
            <button type="button" class="chip-filter" data-etalase-filter="nonakademik" aria-pressed="false">Nonakademik</button>
            <button type="button" class="chip-filter" data-etalase-filter="internasional" aria-pressed="false">Internasional</button>
            <button type="button" class="chip-filter" data-etalase-filter="nasional" aria-pressed="false">Nasional</button>
          </div>

          <div class="etalase-search-wrap">
            <label for="etalase-cari" class="sr-only">Cari prestasi atau nama mahasiswa</label>
            <svg class="icon-svg etalase-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="search" id="etalase-cari" class="input" placeholder="Cari judul, mahasiswa, lomba...">
          </div>
        </div>

        <div class="etalase-grid">
          <?php $foto_terpakai = []; ?>
          <?php foreach ($daftar_terbit as $idx => $item): ?>
            <?php
            $tk = (string) $item['tingkat_kegiatan'];
            $is_utama = ($tk === 'internasional' || $tk === 'nasional');
            $kat_lbl = $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik';
            $tk_lbl = TINGKAT_LABEL[$tk] ?? $tk;
            $foto = foto_arsip_terbit($item, $foto_terpakai);
            $tautan_ig = !empty($item['url_publikasi']) ? (string) $item['url_publikasi'] : $foto['default_url'];
            $cari_blob = implode(' ', [
                $item['judul'],
                $item['capaian'],
                $item['nama_kegiatan'],
                $item['penyelenggara'],
                $item['subkategori'],
                $item['nama_lengkap'],
                $tk_lbl,
            ]);
            ?>
            <article
              class="etalase-card<?= $is_utama ? ' etalase-card--utama' : '' ?>"
              data-etalase-item
              data-reveal
              style="--i: <?= min(5, $idx) ?>;"
              data-kat="<?= e($item['kategori']) ?>"
              data-tingkat="<?= e($tk) ?>"
              data-cari="<?= e($cari_blob) ?>"
            >
              <div class="etalase-card-media">
                <div class="etalase-media-frame">
                  <img
                    src="<?= e(rurl($foto['file'])) ?>"
                    alt="<?= e($foto['alt']) ?>"
                    width="<?= (int) $foto['w'] ?>"
                    height="<?= (int) $foto['h'] ?>"
                    loading="lazy"
                  >
                  <span class="etalase-media-hover" aria-hidden="true">Lihat di Instagram &#8599;</span>
                </div>
                <div class="etalase-card-badges">
                  <span class="badge badge-terbit"><?= e($tk_lbl) ?></span>
                  <span class="pill"><?= e($kat_lbl) ?></span>
                </div>
              </div>

              <div class="etalase-card-body">
                <div>
                  <span class="row-meta" style="display: block; margin-bottom: 4px;"><?= e($item['subkategori']) ?></span>
                  <h3 class="etalase-card-title">
                    <a
                      href="<?= e($tautan_ig) ?>"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="etalase-card-link"
                    ><?= e($item['judul']) ?></a>
                  </h3>
                  <p class="etalase-card-capaian"><?= e($item['capaian']) ?></p>
                  <p class="etalase-card-desc"><?= e($item['nama_kegiatan']) ?> · <?= e($item['penyelenggara']) ?></p>
                </div>

                <div class="etalase-card-foot">
                  <div class="etalase-author">
                    <span class="avatar-monogram avatar-monogram--sm" aria-hidden="true"><?= e(inisial_nama((string) $item['nama_lengkap'])) ?></span>
                    <div>
                      <strong style="display: block; font-size: 0.8125rem;"><?= e($item['nama_lengkap']) ?></strong>
                      <span class="row-meta tabular"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?><?= !empty($item['lokasi']) ? ' · ' . e($item['lokasi']) : '' ?></span>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div id="etalase-kosong" class="state-box" style="margin-top: 20px;" hidden>
          <h3>Tidak ada prestasi yang cocok</h3>
          <p>Ubah filter kategori atau kata kunci pencarian untuk melihat arsip prestasi lainnya.</p>
          <button type="button" class="btn btn-secondary" data-etalase-reset>Tampilkan Semua Prestasi</button>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<footer class="pub-footer">
  <div class="pub-container pub-footer-inner">
    <div>
      <strong style="color: var(--sidebar-text);">RAMS S1 Sistem Informasi Undiksha</strong>
      <span> · Recognition and Achievement Management System</span>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 16px;">
      <a href="<?= e(rurl('masuk.php')) ?>">Masuk Sistem</a>
      <a href="<?= e(rurl('daftar.php')) ?>">Registrasi Mahasiswa</a>
    </div>
  </div>
</footer>

<script src="<?= e(rurl('aset/js/skrip.js')) ?>" defer></script>
</body>
</html>
