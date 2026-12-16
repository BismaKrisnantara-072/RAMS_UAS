<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$dari = trim((string) ($_GET['dari'] ?? ''));
$sampai = trim((string) ($_GET['sampai'] ?? ''));

$where = ['1=1'];
$types = '';
$params = [];

if ($dari !== '' && tanggal_valid($dari)) {
    $where[] = 'p.tanggal_kegiatan >= ?';
    $types .= 's';
    $params[] = $dari;
} else {
    $dari = '';
}
if ($sampai !== '' && tanggal_valid($sampai)) {
    $where[] = 'p.tanggal_kegiatan <= ?';
    $types .= 's';
    $params[] = $sampai;
} else {
    $sampai = '';
}

$cond = implode(' AND ', $where);

$ringkas = db_one(
    $koneksi,
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(p.status = 'terkirim'), 0) AS terkirim,
            COALESCE(SUM(p.status = 'tolak'), 0) AS tolak,
            COALESCE(SUM(p.status = 'terbit'), 0) AS terbit
     FROM pengajuan p WHERE {$cond}",
    $types,
    $params
);

$rekap_kategori = db_all(
    $koneksi,
    "SELECT p.kategori, p.subkategori, COUNT(*) AS total,
            COALESCE(SUM(p.status = 'terbit'), 0) AS terbit
     FROM pengajuan p
     WHERE {$cond}
     GROUP BY p.kategori, p.subkategori
     ORDER BY p.kategori ASC, total DESC",
    $types,
    $params
);

$rekap_tingkat = db_all(
    $koneksi,
    "SELECT p.tingkat_kegiatan, COUNT(*) AS total,
            COALESCE(SUM(p.status = 'terbit'), 0) AS terbit
     FROM pengajuan p
     WHERE {$cond}
     GROUP BY p.tingkat_kegiatan
     ORDER BY total DESC",
    $types,
    $params
);

$rekap_periode = db_all(
    $koneksi,
    "SELECT DATE_FORMAT(p.tanggal_kegiatan, '%Y-%m') AS periode,
            COUNT(*) AS total,
            COALESCE(SUM(p.status = 'terkirim'), 0) AS terkirim,
            COALESCE(SUM(p.status = 'tolak'), 0) AS tolak,
            COALESCE(SUM(p.status = 'terbit'), 0) AS terbit
     FROM pengajuan p
     WHERE {$cond}
     GROUP BY periode
     ORDER BY periode DESC",
    $types,
    $params
);

$rekap_mahasiswa = db_all(
    $koneksi,
    "SELECT u.nama_lengkap, u.nomor_identitas, COUNT(*) AS terbit
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE {$cond} AND p.status = 'terbit'
     GROUP BY u.id_pengguna, u.nama_lengkap, u.nomor_identitas
     ORDER BY terbit DESC, u.nama_lengkap ASC",
    $types,
    $params
);

$total_all = (int) ($ringkas['total'] ?? 0);

$judul_halaman = 'Rekapitulasi Prestasi';
$subjudul_halaman = 'Rekap berdasarkan kategori, tingkat kegiatan, dan periode';
$menu_aktif = 'laporan';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<section class="card no-print" aria-label="Filter Periode Rekapitulasi">
  <form method="get" action="<?= e(rurl('media/laporan.php')) ?>" class="filter-grid filter-grid--3">
    <div class="field-inline">
      <label for="lap-dari">Dari Tanggal Kegiatan</label>
      <input type="date" id="lap-dari" name="dari" class="input tabular" value="<?= e($dari) ?>">
    </div>
    <div class="field-inline">
      <label for="lap-sampai">Sampai Tanggal Kegiatan</label>
      <input type="date" id="lap-sampai" name="sampai" class="input tabular" value="<?= e($sampai) ?>">
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 8px; grid-column: span 2; justify-content: flex-end;">
      <?php if ($dari !== '' || $sampai !== ''): ?>
        <a href="<?= e(rurl('media/laporan.php')) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary">Terapkan Periode</button>
      <button type="button" class="btn btn-secondary" data-cetak>Cetak Rekapitulasi</button>
    </div>
  </form>
</section>

<div class="metric-strip" role="region" aria-label="Ringkasan rekapitulasi">
  <div class="metric-cell">
    <span class="metric-label">Total Pengajuan</span>
    <span class="metric-value tabular"><?= $total_all ?></span>
  </div>
  <div class="metric-cell">
    <span class="metric-label">Terkirim</span>
    <span class="metric-value tabular"><?= (int) ($ringkas['terkirim'] ?? 0) ?></span>
  </div>
  <div class="metric-cell">
    <span class="metric-label">Tolak</span>
    <span class="metric-value tabular"><?= (int) ($ringkas['tolak'] ?? 0) ?></span>
  </div>
  <div class="metric-cell">
    <span class="metric-label">Terbit</span>
    <span class="metric-value tabular"><?= (int) ($ringkas['terbit'] ?? 0) ?></span>
  </div>
</div>

<div class="charts-grid">
  <article class="card">
    <h2 class="section-heading">Rekap Berdasarkan Kategori &amp; Subkategori</h2>
    <?php if ($rekap_kategori === []): ?>
      <p class="row-meta" style="margin: 0;">Tidak ada data pada periode ini.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kategori</th>
              <th>Subkategori</th>
              <th>Total</th>
              <th>Terbit</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rekap_kategori as $r): ?>
              <tr>
                <td><?= $r['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?></td>
                <td><?= e($r['subkategori']) ?></td>
                <td class="tabular"><?= (int) $r['total'] ?></td>
                <td class="tabular"><?= (int) $r['terbit'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </article>

  <article class="card">
    <h2 class="section-heading">Rekap Berdasarkan Tingkat Kegiatan</h2>
    <?php if ($rekap_tingkat === []): ?>
      <p class="row-meta" style="margin: 0;">Tidak ada data pada periode ini.</p>
    <?php else: ?>
      <div class="dist-list">
        <?php foreach ($rekap_tingkat as $r): ?>
          <?php $pct = $total_all > 0 ? (int) round(((int) $r['total'] / $total_all) * 100) : 0; ?>
          <div>
            <div class="dist-head">
              <span class="dist-label"><?= e(TINGKAT_LABEL[$r['tingkat_kegiatan']] ?? $r['tingkat_kegiatan']) ?></span>
              <span class="dist-count tabular"><?= (int) $r['total'] ?> total · <?= (int) $r['terbit'] ?> terbit (<?= $pct ?>%)</span>
            </div>
            <div class="dist-track">
              <div class="dist-fill" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </article>
</div>

<div class="charts-grid">
  <article class="card">
    <h2 class="section-heading">Rekap Berdasarkan Periode Bulanan</h2>
    <?php if ($rekap_periode === []): ?>
      <p class="row-meta" style="margin: 0;">Tidak ada data pada periode ini.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Periode</th>
              <th>Total</th>
              <th>Terkirim</th>
              <th>Tolak</th>
              <th>Terbit</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rekap_periode as $r): ?>
              <tr>
                <td class="tabular"><?= e($r['periode']) ?></td>
                <td class="tabular"><?= (int) $r['total'] ?></td>
                <td class="tabular"><?= (int) $r['terkirim'] ?></td>
                <td class="tabular"><?= (int) $r['tolak'] ?></td>
                <td class="tabular"><?= (int) $r['terbit'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </article>

  <article class="card">
    <h2 class="section-heading">Mahasiswa Berprestasi (Terbit)</h2>
    <?php if ($rekap_mahasiswa === []): ?>
      <p class="row-meta" style="margin: 0;">Belum ada prestasi berstatus Terbit pada periode ini.</p>
    <?php else: ?>
      <ol class="rank-list">
        <?php foreach ($rekap_mahasiswa as $i => $m): ?>
          <li class="rank-row">
            <div class="rank-left">
              <span class="rank-num tabular">#<?= $i + 1 ?></span>
              <span class="rank-name"><?= e($m['nama_lengkap']) ?><?= !empty($m['nomor_identitas']) ? ' (' . e($m['nomor_identitas']) . ')' : '' ?></span>
            </div>
            <span class="badge badge-terbit tabular"><?= (int) $m['terbit'] ?> Terbit</span>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </article>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
