<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$id_user = (int) pengguna_saat_ini()['id_pengguna'];

$semua = db_all(
    $koneksi,
    'SELECT p.*,
            (SELECT COUNT(*) FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan) AS jml_riwayat,
            (SELECT rv.catatan FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan AND rv.keputusan = "tolak" ORDER BY rv.diperiksa_pada DESC, rv.id_verifikasi DESC LIMIT 1) AS catatan_tolak,
            (SELECT pb.tautan_publikasi FROM publikasi pb WHERE pb.id_pengajuan = p.id_pengajuan ORDER BY pb.diterbitkan_pada ASC, pb.id_publikasi ASC LIMIT 1) AS url_terbit
     FROM pengajuan p
     WHERE p.id_pengguna = ?
     ORDER BY p.dibuat_pada DESC, p.id_pengajuan DESC',
    'i',
    [$id_user]
);

$hitung = ['total' => count($semua), 'terkirim' => 0, 'tolak' => 0, 'terbit' => 0];
$kat_hitung = ['akademik' => 0, 'nonakademik' => 0];
$tingkat_hitung = [];
$tolak_pertama = null;

foreach ($semua as $row) {
    $st = $row['status'];
    if (isset($hitung[$st])) {
        $hitung[$st]++;
    }
    if (isset($kat_hitung[$row['kategori']])) {
        $kat_hitung[$row['kategori']]++;
    }
    $tk = $row['tingkat_kegiatan'];
    $tingkat_hitung[$tk] = ($tingkat_hitung[$tk] ?? 0) + 1;
    if ($st === 'tolak' && $tolak_pertama === null) {
        $tolak_pertama = $row;
    }
}

$terbaru = array_slice($semua, 0, 5);

$judul_halaman = 'Dasbor Mahasiswa';
$subjudul_halaman = 'Ringkasan pengajuan prestasi akademik dan nonakademik Anda';
$menu_aktif = 'dasbor';
$aksi_atas = ['label' => '+ Ajukan Prestasi', 'tautan' => 'mahasiswa/tambah_pengajuan.php'];

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="metric-strip" role="navigation" aria-label="Ringkasan status pengajuan">
  <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--ink);" aria-hidden="true"></span>Total Pengajuan</span>
    <span class="metric-value tabular"><?= $hitung['total'] ?></span>
    <span class="metric-hint">Arsip pribadi</span>
  </a>
  <a href="<?= e(rurl('mahasiswa/pengajuan.php?status=terkirim')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-terkirim-fg);" aria-hidden="true"></span>Terkirim</span>
    <span class="metric-value tabular"><?= $hitung['terkirim'] ?></span>
    <span class="metric-hint">Menunggu tinjau</span>
  </a>
  <a href="<?= e(rurl('mahasiswa/pengajuan.php?status=tolak')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-tolak-fg);" aria-hidden="true"></span>Tolak</span>
    <span class="metric-value tabular"><?= $hitung['tolak'] ?></span>
    <span class="metric-hint">Perlu revisi</span>
  </a>
  <a href="<?= e(rurl('mahasiswa/pengajuan.php?status=terbit')) ?>" class="metric-cell">
    <span class="metric-label"><span class="metric-dot" style="background-color: var(--status-terbit-fg);" aria-hidden="true"></span>Terbit</span>
    <span class="metric-value tabular"><?= $hitung['terbit'] ?></span>
    <span class="metric-hint">Tayang resmi</span>
  </a>
</div>

<div class="dash-grid">
  <div class="dash-main">

    <?php if ($tolak_pertama !== null): ?>
      <div class="alert alert-danger" role="region" aria-label="Pengajuan perlu diperbaiki">
        <div>
          <span class="alert-title"><?= $hitung['tolak'] ?> pengajuan perlu diperbaiki</span>
          <span class="alert-text"><?= e($tolak_pertama['judul']) ?></span>
          <?php if (!empty($tolak_pertama['catatan_tolak'])): ?>
            <span class="alert-note">Catatan Tim Media: "<?= e($tolak_pertama['catatan_tolak']) ?>"</span>
          <?php endif; ?>
        </div>
        <a href="<?= e(rurl('mahasiswa/ubah_pengajuan.php?id=' . (int) $tolak_pertama['id_pengajuan'])) ?>" class="btn btn-danger btn-sm">Perbaiki</a>
      </div>
    <?php endif; ?>

    <section class="card" aria-label="Pengajuan Terbaru">
      <div class="rail-head">
        <h2 class="rail-title">Pengajuan Terbaru</h2>
        <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="link-external" style="font-size: 0.8125rem;">Lihat Semua (<?= $hitung['total'] ?>)</a>
      </div>

      <?php if ($terbaru === []): ?>
        <div class="state-box">
          <h3>Belum ada pengajuan prestasi</h3>
          <p>Mulai ajukan prestasi akademik atau nonakademik Anda untuk diperiksa Tim Media.</p>
          <a href="<?= e(rurl('mahasiswa/tambah_pengajuan.php')) ?>" class="btn btn-primary">+ Ajukan Prestasi</a>
        </div>
      <?php else: ?>
        <div class="table-wrap responsive-table">
          <table>
            <thead>
              <tr>
                <th>Prestasi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($terbaru as $item): ?>
                <?php
                $st = $item['status'];
                $bisa_ubah = ($st === 'tolak') || ($st === 'terkirim' && (int) $item['jml_riwayat'] === 0);
                ?>
                <tr>
                  <td data-label="Prestasi">
                    <span class="row-title"><?= e($item['judul']) ?></span>
                    <span class="row-meta"><?= e($item['capaian']) ?> · <?= $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?> · <?= e(TINGKAT_LABEL[$item['tingkat_kegiatan']] ?? $item['tingkat_kegiatan']) ?></span>
                  </td>
                  <td data-label="Tanggal" class="tabular cell-nowrap"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?></td>
                  <td data-label="Status"><span class="badge badge-<?= e($st) ?>"><?= e(STATUS_LABEL[$st] ?? $st) ?></span></td>
                  <td data-label="Aksi">
                    <div class="row-actions">
                      <a href="<?= e(rurl('mahasiswa/detail_pengajuan.php?id=' . (int) $item['id_pengajuan'])) ?>" class="btn btn-secondary btn-sm">Detail</a>
                      <?php if ($bisa_ubah): ?>
                        <a href="<?= e(rurl('mahasiswa/ubah_pengajuan.php?id=' . (int) $item['id_pengajuan'])) ?>" class="btn <?= $st === 'tolak' ? 'btn-danger' : 'btn-secondary' ?> btn-sm"><?= $st === 'tolak' ? 'Perbaiki' : 'Ubah' ?></a>
                      <?php endif; ?>
                      <?php if ($st === 'terbit' && !empty($item['url_terbit'])): ?>
                        <a href="<?= e($item['url_terbit']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Publikasi</a>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <aside class="dash-rail" aria-label="Ringkasan dan Referensi Publikasi">
    <section class="card" aria-label="Ringkasan Status dan Sebaran">
      <div class="rail-head">
        <h2 class="rail-title">Ringkasan Status &amp; Sebaran</h2>
        <span class="row-meta tabular"><?= $hitung['total'] ?> data</span>
      </div>

      <?php
      $r = 40;
      $keliling = 2 * M_PI * $r;
      $segmen = [
          ['kunci' => 'terbit', 'label' => 'Terbit', 'jumlah' => $hitung['terbit'], 'warna' => 'var(--status-terbit-fg)'],
          ['kunci' => 'terkirim', 'label' => 'Terkirim', 'jumlah' => $hitung['terkirim'], 'warna' => 'var(--status-terkirim-fg)'],
          ['kunci' => 'tolak', 'label' => 'Tolak', 'jumlah' => $hitung['tolak'], 'warna' => 'var(--status-tolak-fg)'],
      ];
      $offset = 0.0;
      ?>
      <div class="donut-wrap">
        <svg class="donut-svg" viewBox="0 0 108 108" role="img" aria-label="Grafik donat proporsi status pengajuan">
          <circle cx="54" cy="54" r="<?= $r ?>" fill="none" stroke="var(--surface-subtle)" stroke-width="14"></circle>
          <?php if ($hitung['total'] > 0): ?>
            <?php foreach ($segmen as $seg): ?>
              <?php if ($seg['jumlah'] > 0): ?>
                <?php $panjang = ($seg['jumlah'] / $hitung['total']) * $keliling; ?>
                <circle cx="54" cy="54" r="<?= $r ?>" fill="none" stroke="<?= e($seg['warna']) ?>" stroke-width="14" stroke-dasharray="<?= number_format($panjang, 2, '.', '') ?> <?= number_format($keliling - $panjang, 2, '.', '') ?>" stroke-dashoffset="<?= number_format(-$offset, 2, '.', '') ?>" transform="rotate(-90 54 54)"></circle>
                <?php $offset += $panjang; ?>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php endif; ?>
          <text x="54" y="52" text-anchor="middle" class="donut-num tabular"><?= $hitung['total'] ?></text>
          <text x="54" y="67" text-anchor="middle" class="donut-lbl">Total</text>
        </svg>

        <div class="donut-legend">
          <?php foreach ($segmen as $seg): ?>
            <?php $pct = $hitung['total'] > 0 ? (int) round(($seg['jumlah'] / $hitung['total']) * 100) : 0; ?>
            <a href="<?= e(rurl('mahasiswa/pengajuan.php?status=' . $seg['kunci'])) ?>" class="legend-link">
              <span class="legend-left">
                <span class="legend-dot" style="background-color: <?= e($seg['warna']) ?>;"></span>
                <span><?= e($seg['label']) ?></span>
              </span>
              <span class="tabular"><?= $seg['jumlah'] ?> (<?= $pct ?>%)</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="dist-list">
        <?php foreach ([['label' => 'Akademik', 'jml' => $kat_hitung['akademik'], 'muted' => false], ['label' => 'Nonakademik', 'jml' => $kat_hitung['nonakademik'], 'muted' => true]] as $kat): ?>
          <?php $pctKat = $hitung['total'] > 0 ? (int) round(($kat['jml'] / $hitung['total']) * 100) : 0; ?>
          <div>
            <div class="dist-head">
              <span class="dist-label"><?= e($kat['label']) ?></span>
              <span class="dist-count tabular"><?= $kat['jml'] ?> (<?= $pctKat ?>%)</span>
            </div>
            <div class="dist-track">
              <div class="dist-fill<?= $kat['muted'] ? ' dist-fill--muted' : '' ?>" style="width: <?= $pctKat ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="level-chips">
        <?php if ($tingkat_hitung === []): ?>
          <span class="level-chip">Belum ada data tingkat</span>
        <?php else: ?>
          <?php foreach ($tingkat_hitung as $kode => $jml): ?>
            <span class="level-chip tabular"><?= e(TINGKAT_LABEL[$kode] ?? $kode) ?>: <?= $jml ?></span>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </aside>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
