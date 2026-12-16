<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$q = trim((string) ($_GET['q'] ?? ''));
$kategori = trim((string) ($_GET['kategori'] ?? ''));
$tingkat = trim((string) ($_GET['tingkat'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));
$dari = trim((string) ($_GET['dari'] ?? ''));
$sampai = trim((string) ($_GET['sampai'] ?? ''));

$where = ['1=1'];
$types = '';
$params = [];

if ($q !== '') {
    $where[] = '(p.judul LIKE ? OR p.nama_kegiatan LIKE ? OR u.nama_lengkap LIKE ? OR u.nomor_identitas LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
if (array_key_exists($kategori, KATEGORI_SUBKATEGORI)) {
    $where[] = 'p.kategori = ?';
    $types .= 's';
    $params[] = $kategori;
}
if (array_key_exists($tingkat, TINGKAT_LABEL)) {
    $where[] = 'p.tingkat_kegiatan = ?';
    $types .= 's';
    $params[] = $tingkat;
}
if (array_key_exists($status, STATUS_LABEL)) {
    $where[] = 'p.status = ?';
    $types .= 's';
    $params[] = $status;
}
if ($dari !== '' && tanggal_valid($dari)) {
    $where[] = 'p.tanggal_kegiatan >= ?';
    $types .= 's';
    $params[] = $dari;
}
if ($sampai !== '' && tanggal_valid($sampai)) {
    $where[] = 'p.tanggal_kegiatan <= ?';
    $types .= 's';
    $params[] = $sampai;
}

$sql = 'SELECT p.*, u.nama_lengkap, u.nomor_identitas
        FROM pengajuan p
        JOIN pengguna u ON u.id_pengguna = p.id_pengguna
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY FIELD(p.status, "terkirim", "tolak", "terbit"), p.dibuat_pada DESC, p.id_pengajuan DESC';

$daftar = db_all($koneksi, $sql, $types, $params);
$ringkas_st = db_one(
    $koneksi,
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "terkirim"), 0) AS terkirim,
            COALESCE(SUM(status = "tolak"), 0) AS tolak,
            COALESCE(SUM(status = "terbit"), 0) AS terbit
     FROM pengajuan'
);
$ada_filter = ($q !== '' || $kategori !== '' || $tingkat !== '' || $status !== '' || $dari !== '' || $sampai !== '');

$judul_halaman = 'Daftar Pengajuan Mahasiswa';
$subjudul_halaman = 'Saring, periksa, dan tindak lanjuti seluruh pengajuan prestasi';
$menu_aktif = 'pengajuan';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<section class="card" aria-label="Filter dan Daftar Pengajuan">
  <div class="rail-head">
    <h2 class="rail-title">Seluruh Pengajuan</h2>
    <span class="row-meta tabular"><?= count($daftar) ?> data</span>
  </div>

  <div class="status-pills" role="navigation" aria-label="Pintasan status pengajuan">
    <a href="<?= e(rurl('media/pengajuan.php')) ?>" class="status-pill"<?= $status === '' ? ' aria-current="page"' : '' ?>>Semua <span class="tabular">(<?= (int) ($ringkas_st['total'] ?? 0) ?>)</span></a>
    <?php foreach (STATUS_LABEL as $kode => $lbl): ?>
      <a href="<?= e(rurl('media/pengajuan.php?status=' . $kode)) ?>" class="status-pill"<?= $status === $kode ? ' aria-current="page"' : '' ?>><?= e($lbl) ?> <span class="tabular">(<?= (int) ($ringkas_st[$kode] ?? 0) ?>)</span></a>
    <?php endforeach; ?>
  </div>

  <form method="get" action="<?= e(rurl('media/pengajuan.php')) ?>" class="filter-grid filter-grid--media">
    <div class="field-inline">
      <label for="m-q">Cari Judul, Mahasiswa, atau NIM</label>
      <input type="search" id="m-q" name="q" class="input" value="<?= e($q) ?>" placeholder="Kata kunci...">
    </div>
    <div class="field-inline">
      <label for="m-kat">Kategori</label>
      <select id="m-kat" name="kategori" class="input">
        <option value="">Semua</option>
        <option value="akademik"<?= $kategori === 'akademik' ? ' selected' : '' ?>>Akademik</option>
        <option value="nonakademik"<?= $kategori === 'nonakademik' ? ' selected' : '' ?>>Nonakademik</option>
      </select>
    </div>
    <div class="field-inline">
      <label for="m-tingkat">Tingkat</label>
      <select id="m-tingkat" name="tingkat" class="input">
        <option value="">Semua</option>
        <?php foreach (TINGKAT_LABEL as $kode => $lbl): ?>
          <option value="<?= e($kode) ?>"<?= $tingkat === $kode ? ' selected' : '' ?>><?= e($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field-inline">
      <label for="m-dari">Dari Tanggal</label>
      <input type="date" id="m-dari" name="dari" class="input tabular" value="<?= e($dari) ?>">
    </div>
    <div class="field-inline">
      <label for="m-sampai">Sampai Tanggal</label>
      <input type="date" id="m-sampai" name="sampai" class="input tabular" value="<?= e($sampai) ?>">
    </div>
    <div class="field-inline">
      <label for="m-st">Status</label>
      <select id="m-st" name="status" class="input">
        <option value="">Semua</option>
        <?php foreach (STATUS_LABEL as $kode => $lbl): ?>
          <option value="<?= e($kode) ?>"<?= $status === $kode ? ' selected' : '' ?>><?= e($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display: flex; gap: 8px; grid-column: 1 / -1; justify-content: flex-end;">
      <?php if ($ada_filter): ?>
        <a href="<?= e(rurl('media/pengajuan.php')) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary">Terapkan Filter</button>
    </div>
  </form>

  <?php if ($daftar === []): ?>
    <div class="state-box">
      <h3>Tidak ada pengajuan yang sesuai</h3>
      <p>Sesuaikan kata kunci atau rentang tanggal untuk melihat data pengajuan lainnya.</p>
      <?php if ($ada_filter): ?>
        <a href="<?= e(rurl('media/pengajuan.php')) ?>" class="btn btn-secondary">Reset Filter</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="table-wrap responsive-table">
      <table>
        <thead>
          <tr>
            <th>Prestasi</th>
            <th>Pengusul</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $item): ?>
            <?php $st = $item['status']; ?>
            <tr>
              <td data-label="Prestasi">
                <span class="row-title"><?= e($item['judul']) ?></span>
                <span class="row-meta"><?= e($item['capaian']) ?> · <?= $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?> · <?= e(TINGKAT_LABEL[$item['tingkat_kegiatan']] ?? $item['tingkat_kegiatan']) ?></span>
              </td>
              <td data-label="Pengusul">
                <span><?= e($item['nama_lengkap']) ?></span>
                <?php if (!empty($item['nomor_identitas'])): ?>
                  <span class="row-meta tabular" style="display: block;">NIM <?= e($item['nomor_identitas']) ?></span>
                <?php endif; ?>
              </td>
              <td data-label="Tanggal" class="tabular cell-nowrap"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?></td>
              <td data-label="Status"><span class="badge badge-<?= e($st) ?>"><?= e(STATUS_LABEL[$st] ?? $st) ?></span></td>
              <td data-label="Aksi">
                <a href="<?= e(rurl('media/detail_pengajuan.php?id=' . (int) $item['id_pengajuan'])) ?>" class="btn <?= $st === 'terkirim' ? 'btn-primary' : 'btn-secondary' ?> btn-sm"><?= $st === 'terkirim' ? 'Periksa' : 'Detail' ?></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
