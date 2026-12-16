<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$media = trim((string) ($_GET['media'] ?? ''));
$q = trim((string) ($_GET['q'] ?? ''));

$where = ['1=1'];
$types = '';
$params = [];

if (array_key_exists($media, MEDIA_LABEL)) {
    $where[] = 'pb.media_publikasi = ?';
    $types .= 's';
    $params[] = $media;
}
if ($q !== '') {
    $where[] = '(p.judul LIKE ? OR u.nama_lengkap LIKE ? OR pb.tautan_publikasi LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}

$sql = 'SELECT pb.*, p.judul, p.kategori, p.tingkat_kegiatan,
               u.nama_lengkap AS nama_mahasiswa, u.nomor_identitas,
               pub.nama_lengkap AS nama_penerbit
        FROM publikasi pb
        JOIN pengajuan p ON p.id_pengajuan = pb.id_pengajuan
        JOIN pengguna u ON u.id_pengguna = p.id_pengguna
        JOIN pengguna pub ON pub.id_pengguna = pb.id_penerbit
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY pb.diterbitkan_pada DESC, pb.id_publikasi DESC';

$daftar = db_all($koneksi, $sql, $types, $params);
$ada_filter = ($media !== '' || $q !== '');

$judul_halaman = 'Daftar Publikasi';
$subjudul_halaman = 'Arsip seluruh tautan publikasi prestasi resmi program studi';
$menu_aktif = 'publikasi';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<section class="card" aria-label="Arsip Tautan Publikasi">
  <div class="rail-head">
    <h2 class="rail-title">Tautan Publikasi Tercatat</h2>
    <span class="row-meta tabular"><?= count($daftar) ?> tautan</span>
  </div>

  <form method="get" action="<?= e(rurl('media/publikasi.php')) ?>" class="filter-grid filter-grid--3">
    <div class="field-inline">
      <label for="pub-q">Cari Judul, Mahasiswa, atau URL</label>
      <input type="search" id="pub-q" name="q" class="input" value="<?= e($q) ?>" placeholder="Kata kunci...">
    </div>
    <div class="field-inline">
      <label for="pub-media">Media Publikasi</label>
      <select id="pub-media" name="media" class="input">
        <option value="">Semua</option>
        <?php foreach (MEDIA_LABEL as $kode => $lbl): ?>
          <option value="<?= e($kode) ?>"<?= $media === $kode ? ' selected' : '' ?>><?= e($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <?php if ($ada_filter): ?>
        <a href="<?= e(rurl('media/publikasi.php')) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($daftar === []): ?>
    <div class="state-box">
      <h3>Belum ada publikasi sesuai filter</h3>
      <p>Publikasi baru dicatat melalui halaman pemeriksaan pengajuan berstatus Terkirim.</p>
      <?php if ($ada_filter): ?>
        <a href="<?= e(rurl('media/publikasi.php')) ?>" class="btn btn-secondary">Reset Filter</a>
      <?php else: ?>
        <a href="<?= e(rurl('media/pengajuan.php?status=terkirim')) ?>" class="btn btn-primary">Periksa Antrean</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="table-wrap responsive-table">
      <table>
        <thead>
          <tr>
            <th>Prestasi</th>
            <th>Media &amp; Tautan</th>
            <th>Tanggal Terbit</th>
            <th>Penerbit</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $row): ?>
            <tr>
              <td data-label="Prestasi">
                <span class="row-title"><?= e($row['judul']) ?></span>
                <span class="row-meta"><?= e($row['nama_mahasiswa']) ?><?= !empty($row['nomor_identitas']) ? ' · NIM ' . e($row['nomor_identitas']) : '' ?></span>
              </td>
              <td data-label="Media & Tautan">
                <strong style="display: block; font-size: 0.8125rem;"><?= e(MEDIA_LABEL[$row['media_publikasi']] ?? $row['media_publikasi']) ?></strong>
                <a href="<?= e($row['tautan_publikasi']) ?>" target="_blank" rel="noopener noreferrer" class="link-external"><?= e($row['tautan_publikasi']) ?></a>
              </td>
              <td data-label="Tanggal Terbit" class="tabular cell-nowrap"><?= e(format_tanggal_id($row['diterbitkan_pada'])) ?></td>
              <td data-label="Penerbit"><?= e($row['nama_penerbit']) ?></td>
              <td data-label="Aksi">
                <a href="<?= e(rurl('media/detail_pengajuan.php?id=' . (int) $row['id_pengajuan'])) ?>" class="btn btn-secondary btn-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
