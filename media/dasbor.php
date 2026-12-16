<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$kat_grafik = trim((string) ($_GET['kat'] ?? ''));
if (!array_key_exists($kat_grafik, KATEGORI_SUBKATEGORI)) {
    $kat_grafik = '';
}

$kpi = db_one(
    $koneksi,
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "terkirim"), 0) AS terkirim,
            COALESCE(SUM(status = "tolak"), 0) AS tolak,
            COALESCE(SUM(status = "terbit"), 0) AS terbit,
            COALESCE(SUM(kategori = "akademik"), 0) AS akademik,
            COALESCE(SUM(kategori = "nonakademik"), 0) AS nonakademik
     FROM pengajuan'
);

$total = (int) ($kpi['total'] ?? 0);

// 6 bulan terakhir untuk grafik batang minimalis
$bulan_id = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$slot_bulan = [];
for ($i = 5; $i >= 0; $i--) {
    $ts = strtotime("-{$i} months");
    $ym = date('Y-m', $ts);
    $slot_bulan[$ym] = [
        'label' => $bulan_id[(int) date('n', $ts)],
        'tahun' => date('Y', $ts),
        'jumlah' => 0,
    ];
}

$awal_ym = array_key_first($slot_bulan) . '-01';
$sql_tren = 'SELECT DATE_FORMAT(tanggal_kegiatan, "%Y-%m") AS ym, COUNT(*) AS jml
             FROM pengajuan
             WHERE tanggal_kegiatan >= ?';
$types_tren = 's';
$params_tren = [$awal_ym];
if ($kat_grafik !== '') {
    $sql_tren .= ' AND kategori = ?';
    $types_tren .= 's';
    $params_tren[] = $kat_grafik;
}
$sql_tren .= ' GROUP BY ym';
foreach (db_all($koneksi, $sql_tren, $types_tren, $params_tren) as $row) {
    if (isset($slot_bulan[$row['ym']])) {
        $slot_bulan[$row['ym']]['jumlah'] = (int) $row['jml'];
    }
}

$total_tren = 0;
$maks_tren = 1;
$puncak_idx = 0;
$puncak_label = '';
$puncak_jml = -1;
$i_slot = 0;
foreach ($slot_bulan as $s) {
    $total_tren += $s['jumlah'];
    if ($s['jumlah'] > $maks_tren) {
        $maks_tren = $s['jumlah'];
    }
    if ($s['jumlah'] >= $puncak_jml) {
        $puncak_jml = $s['jumlah'];
        $puncak_label = $s['label'] . ' ' . $s['tahun'];
        $puncak_idx = $i_slot;
    }
    $i_slot++;
}

// Sebaran tingkat kegiatan
$tingkat_counts = array_fill_keys(array_keys(TINGKAT_LABEL), 0);
foreach (db_all($koneksi, 'SELECT tingkat_kegiatan, COUNT(*) AS jml FROM pengajuan GROUP BY tingkat_kegiatan') as $row) {
    if (isset($tingkat_counts[$row['tingkat_kegiatan']])) {
        $tingkat_counts[$row['tingkat_kegiatan']] = (int) $row['jml'];
    }
}
arsort($tingkat_counts);

// Antrean menunggu pemeriksaan (terkirim)
$antrean = db_all(
    $koneksi,
    'SELECT p.id_pengajuan, p.judul, p.kategori, p.tingkat_kegiatan, p.tanggal_kegiatan, p.status,
            u.nama_lengkap, u.nomor_identitas
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.status = "terkirim"
     ORDER BY p.dibuat_pada ASC, p.id_pengajuan ASC
     LIMIT 8'
);

// Peringkat mahasiswa berdasarkan prestasi terbit (khusus Tim Media)
$peringkat = db_all(
    $koneksi,
    'SELECT u.nama_lengkap, u.nomor_identitas, COUNT(*) AS jml_terbit
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.status = "terbit"
     GROUP BY u.id_pengguna, u.nama_lengkap, u.nomor_identitas
     ORDER BY jml_terbit DESC, u.nama_lengkap ASC
     LIMIT 5'
);

$judul_halaman = 'Dasbor Tim Media';
$subjudul_halaman = 'Statistik seluruh mahasiswa, antrean pemeriksaan, dan rekapitulasi singkat';
$menu_aktif = 'dasbor';
$aksi_atas = ['label' => 'Rekapitulasi', 'tautan' => 'media/laporan.php'];

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="metric-strip" role="navigation" aria-label="Statistik pengajuan seluruh mahasiswa">
  <a href="<?= e(rurl('media/pengajuan.php')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--ink);" aria-hidden="true"></span>Total Seluruh Pengajuan</span>
    <span class="metric-value tabular"><?= $total ?></span>
    <span class="metric-hint">Akademik &amp; nonakademik</span>
  </a>
  <a href="<?= e(rurl('media/pengajuan.php?status=terkirim')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-terkirim-fg);" aria-hidden="true"></span>Menunggu Pemeriksaan</span>
    <span class="metric-value tabular"><?= (int) ($kpi['terkirim'] ?? 0) ?></span>
    <span class="metric-hint">Perlu tindak lanjut</span>
  </a>
  <a href="<?= e(rurl('media/pengajuan.php?status=tolak')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-tolak-fg);" aria-hidden="true"></span>Ditolak</span>
    <span class="metric-value tabular"><?= (int) ($kpi['tolak'] ?? 0) ?></span>
    <span class="metric-hint">Menunggu revisi mahasiswa</span>
  </a>
  <a href="<?= e(rurl('media/pengajuan.php?status=terbit')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-terbit-fg);" aria-hidden="true"></span>Terbit</span>
    <span class="metric-value tabular"><?= (int) ($kpi['terbit'] ?? 0) ?></span>
    <span class="metric-hint">Sudah dipublikasikan</span>
  </a>
</div>

<div class="charts-grid">
  <article class="card">
    <div class="chart-card-head">
      <div>
        <h2 class="rail-title">Tren Pengajuan 6 Bulan Terakhir</h2>
        <span class="row-meta">Berdasarkan tanggal kegiatan</span>
      </div>
      <div class="seg-pills" role="group" aria-label="Filter kategori grafik tren">
        <a href="<?= e(rurl('media/dasbor.php')) ?>" class="seg-pill<?= $kat_grafik === '' ? ' is-active' : '' ?>">Semua</a>
        <a href="<?= e(rurl('media/dasbor.php?kat=akademik')) ?>" class="seg-pill<?= $kat_grafik === 'akademik' ? ' is-active' : '' ?>">Akademik</a>
        <a href="<?= e(rurl('media/dasbor.php?kat=nonakademik')) ?>" class="seg-pill<?= $kat_grafik === 'nonakademik' ? ' is-active' : '' ?>">Nonakademik</a>
      </div>
    </div>

    <?php
    $chartTop = 26;
    $chartBottom = 182;
    $chartHeight = $chartBottom - $chartTop;
    $leftPad = 32;
    $slotW = (520 - $leftPad - 12) / count($slot_bulan);
    $barW = 30;
    ?>
    <svg class="chart-svg" viewBox="0 0 520 220" role="img" aria-label="Grafik batang jumlah pengajuan per bulan">
      <?php foreach ([0, 0.5, 1] as $step): ?>
        <?php $y = $chartBottom - $step * $chartHeight; ?>
        <line x1="<?= $leftPad ?>" y1="<?= number_format($y, 1, '.', '') ?>" x2="508" y2="<?= number_format($y, 1, '.', '') ?>" stroke="var(--border)"<?= $step > 0 ? ' stroke-dasharray="3 3"' : '' ?>></line>
        <text x="<?= $leftPad - 8 ?>" y="<?= number_format($y + 4, 1, '.', '') ?>" text-anchor="end" font-size="11" fill="var(--muted)"><?= (int) round($step * $maks_tren) ?></text>
      <?php endforeach; ?>

      <?php $idx = 0; foreach ($slot_bulan as $s): ?>
        <?php
        $val = $s['jumlah'];
        $h = ($val / $maks_tren) * $chartHeight;
        $x = $leftPad + $idx * $slotW + ($slotW - $barW) / 2;
        $y = $chartBottom - $h;
        $h_draw = max($val > 0 ? 4 : 0, $h);
        $is_peak = ($idx === $puncak_idx && $val > 0);
        ?>
        <rect class="chart-bar-rect" x="<?= number_format($x, 1, '.', '') ?>" y="<?= number_format($y, 1, '.', '') ?>" width="<?= $barW ?>" height="<?= number_format($h_draw, 1, '.', '') ?>" rx="5" fill="<?= $is_peak ? 'var(--gold-fill)' : 'var(--gold-accent)' ?>"></rect>
        <text x="<?= number_format($x + $barW / 2, 1, '.', '') ?>" y="<?= number_format(max(14, $y - 7), 1, '.', '') ?>" text-anchor="middle" font-size="12" font-weight="700" fill="var(--ink)"><?= $val ?></text>
        <text x="<?= number_format($x + $barW / 2, 1, '.', '') ?>" y="<?= $chartBottom + 20 ?>" text-anchor="middle" font-size="12" font-weight="600" fill="var(--muted)"><?= e($s['label']) ?></text>
        <?php $idx++; endforeach; ?>
    </svg>

    <p class="field-hint" style="margin: 10px 0 0;">
      Total 6 bulan: <?= $total_tren ?> pengajuan. Puncak pada <?= e($puncak_label) ?> (<?= max(0, $puncak_jml) ?> pengajuan).
    </p>
  </article>

  <article class="card">
    <div class="chart-card-head">
      <div>
        <h2 class="rail-title">Sebaran Tingkat Kegiatan</h2>
        <span class="row-meta">Diurutkan dari jumlah terbanyak</span>
      </div>
    </div>
    <div class="dist-list">
      <?php foreach ($tingkat_counts as $kode => $jml): ?>
        <?php $pct = $total > 0 ? (int) round(($jml / $total) * 100) : 0; ?>
        <div>
          <div class="dist-head">
            <span class="dist-label"><?= e(TINGKAT_LABEL[$kode] ?? $kode) ?></span>
            <span class="dist-count tabular"><?= $jml ?> (<?= $pct ?>%)</span>
          </div>
          <div class="dist-track">
            <div class="dist-fill" style="width: <?= $pct ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="level-bar-footer">
      <span>Akademik: <?= (int) ($kpi['akademik'] ?? 0) ?></span>
      <span>Nonakademik: <?= (int) ($kpi['nonakademik'] ?? 0) ?></span>
    </div>
  </article>
</div>

<div class="charts-grid">
  <article class="card">
    <div class="rail-head">
      <h2 class="rail-title">Antrean Menunggu Pemeriksaan</h2>
      <a href="<?= e(rurl('media/pengajuan.php?status=terkirim')) ?>" class="link-external" style="font-size: 0.8125rem;">Lihat Semua</a>
    </div>

    <?php if ($antrean === []): ?>
      <div class="state-box">
        <h3>Antrean pemeriksaan kosong</h3>
        <p>Semua pengajuan mahasiswa sudah diperiksa Tim Media.</p>
      </div>
    <?php else: ?>
      <div class="table-wrap responsive-table">
        <table>
          <thead>
            <tr>
              <th>Prestasi</th>
              <th>Pengusul</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($antrean as $item): ?>
              <tr>
                <td data-label="Prestasi">
                  <span class="row-title"><?= e($item['judul']) ?></span>
                  <span class="row-meta"><?= $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?> · <?= e(TINGKAT_LABEL[$item['tingkat_kegiatan']] ?? $item['tingkat_kegiatan']) ?></span>
                </td>
                <td data-label="Pengusul">
                  <span><?= e($item['nama_lengkap']) ?></span>
                  <?php if (!empty($item['nomor_identitas'])): ?>
                    <span class="row-meta tabular" style="display: block;">NIM <?= e($item['nomor_identitas']) ?></span>
                  <?php endif; ?>
                </td>
                <td data-label="Tanggal" class="tabular cell-nowrap"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?></td>
                <td data-label="Aksi">
                  <div class="row-actions">
                    <a href="<?= e(rurl('media/detail_pengajuan.php?id=' . (int) $item['id_pengajuan'])) ?>" class="btn btn-primary btn-sm">Periksa</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </article>

  <article class="card">
    <div class="rail-head">
      <div>
        <h2 class="rail-title">Peringkat Prestasi Terbit</h2>
        <span class="row-meta">Khusus Tim Media</span>
      </div>
      <a href="<?= e(rurl('media/laporan.php')) ?>" class="link-external" style="font-size: 0.8125rem;">Rekap Lengkap</a>
    </div>
    <?php if ($peringkat === []): ?>
      <p class="row-meta" style="margin: 0;">Belum ada prestasi berstatus Terbit.</p>
    <?php else: ?>
      <ol class="rank-list">
        <?php foreach ($peringkat as $i => $p): ?>
          <li class="rank-row">
            <div class="rank-left">
              <span class="rank-num<?= $i === 0 ? ' rank-num--top' : '' ?> tabular">#<?= $i + 1 ?></span>
              <span class="avatar-monogram avatar-monogram--sm" aria-hidden="true"><?= e(inisial_nama((string) $p['nama_lengkap'])) ?></span>
              <span class="rank-name"><?= e($p['nama_lengkap']) ?><?= !empty($p['nomor_identitas']) ? ' (' . e($p['nomor_identitas']) . ')' : '' ?></span>
            </div>
            <span class="badge badge-terbit tabular"><?= (int) $p['jml_terbit'] ?> Terbit</span>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </article>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
