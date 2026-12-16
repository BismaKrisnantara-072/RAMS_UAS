<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$id_user = (int) pengguna_saat_ini()['id_pengguna'];

$q = trim((string) ($_GET['q'] ?? ''));
$kategori = trim((string) ($_GET['kategori'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));

$where = ['p.id_pengguna = ?'];
$types = 'i';
$params = [$id_user];

if ($q !== '') {
    $where[] = '(p.judul LIKE ? OR p.nama_kegiatan LIKE ? OR p.capaian LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if (array_key_exists($kategori, KATEGORI_SUBKATEGORI)) {
    $where[] = 'p.kategori = ?';
    $types .= 's';
    $params[] = $kategori;
}
if (array_key_exists($status, STATUS_LABEL)) {
    $where[] = 'p.status = ?';
    $types .= 's';
    $params[] = $status;
}

$sql = 'SELECT p.*,
               (SELECT COUNT(*) FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan) AS jml_riwayat,
               (SELECT pb.tautan_publikasi FROM publikasi pb WHERE pb.id_pengajuan = p.id_pengajuan ORDER BY pb.diterbitkan_pada ASC, pb.id_publikasi ASC LIMIT 1) AS url_terbit
        FROM pengajuan p
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY p.dibuat_pada DESC, p.id_pengajuan DESC';

$daftar = db_all($koneksi, $sql, $types, $params);
$ringkas_st = db_one(
    $koneksi,
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(status = "terkirim"), 0) AS terkirim,
            COALESCE(SUM(status = "tolak"), 0) AS tolak,
            COALESCE(SUM(status = "terbit"), 0) AS terbit
     FROM pengajuan WHERE id_pengguna = ?',
    'i',
    [$id_user]
);

$judul_halaman = 'Pengajuan Saya';
$subjudul_halaman = 'Kelola seluruh pengajuan prestasi yang pernah Anda kirim';
$menu_aktif = 'pengajuan';
$aksi_atas = ['label' => '+ Ajukan Prestasi', 'tautan' => 'mahasiswa/tambah_pengajuan.php'];

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<section class="card" aria-label="Daftar Pengajuan Saya">
  <div class="rail-head">
    <h2 class="rail-title">Daftar Pengajuan</h2>
    <span class="row-meta tabular"><?= count($daftar) ?> data</span>
  </div>

  <div class="status-pills" role="navigation" aria-label="Pintasan status pengajuan">
    <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="status-pill"<?= $status === '' ? ' aria-current="page"' : '' ?>>Semua <span class="tabular">(<?= (int) ($ringkas_st['total'] ?? 0) ?>)</span></a>
    <?php foreach (STATUS_LABEL as $kode => $lbl): ?>
      <a href="<?= e(rurl('mahasiswa/pengajuan.php?status=' . $kode)) ?>" class="status-pill"<?= $status === $kode ? ' aria-current="page"' : '' ?>><?= e($lbl) ?> <span class="tabular">(<?= (int) ($ringkas_st[$kode] ?? 0) ?>)</span></a>
    <?php endforeach; ?>
  </div>

  <form method="get" action="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="filter-grid filter-grid--3">
    <div class="field-inline">
      <label for="f-q">Cari Judul, Kegiatan, atau Capaian</label>
      <input type="search" id="f-q" name="q" class="input" value="<?= e($q) ?>" placeholder="Ketik kata kunci...">
    </div>
    <div class="field-inline">
      <label for="f-kat">Kategori</label>
      <select id="f-kat" name="kategori" class="input">
        <option value="">Semua</option>
        <option value="akademik"<?= $kategori === 'akademik' ? ' selected' : '' ?>>Akademik</option>
        <option value="nonakademik"<?= $kategori === 'nonakademik' ? ' selected' : '' ?>>Nonakademik</option>
      </select>
    </div>
    <div class="field-inline">
      <label for="f-st">Status</label>
      <select id="f-st" name="status" class="input">
        <option value="">Semua</option>
        <?php foreach (STATUS_LABEL as $kode => $lbl): ?>
          <option value="<?= e($kode) ?>"<?= $status === $kode ? ' selected' : '' ?>><?= e($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <?php if ($q !== '' || $kategori !== '' || $status !== ''): ?>
        <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($daftar === []): ?>
    <div class="state-box">
      <h3>Tidak ada pengajuan ditemukan</h3>
      <p><?= ($q !== '' || $kategori !== '' || $status !== '') ? 'Ubah kata kunci atau filter status untuk melihat data lain.' : 'Anda belum mengirim pengajuan prestasi apa pun.' ?></p>
      <?php if ($q !== '' || $kategori !== '' || $status !== ''): ?>
        <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="btn btn-secondary">Reset Filter</a>
      <?php else: ?>
        <a href="<?= e(rurl('mahasiswa/tambah_pengajuan.php')) ?>" class="btn btn-primary">+ Ajukan Prestasi</a>
      <?php endif; ?>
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
          <?php foreach ($daftar as $item): ?>
            <?php
            $id = (int) $item['id_pengajuan'];
            $st = $item['status'];
            $tanpa_riwayat = (int) $item['jml_riwayat'] === 0;
            $bisa_ubah = ($st === 'tolak') || ($st === 'terkirim' && $tanpa_riwayat);
            $bisa_hapus = ($st === 'terkirim' && $tanpa_riwayat);
            ?>
            <tr>
              <td data-label="Prestasi">
                <span class="row-title"><?= e($item['judul']) ?></span>
                <span class="row-meta"><?= e($item['capaian']) ?> · <?= $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?> (<?= e($item['subkategori']) ?>) · <?= e(TINGKAT_LABEL[$item['tingkat_kegiatan']] ?? $item['tingkat_kegiatan']) ?></span>
              </td>
              <td data-label="Tanggal" class="tabular cell-nowrap"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?></td>
              <td data-label="Status"><span class="badge badge-<?= e($st) ?>"><?= e(STATUS_LABEL[$st] ?? $st) ?></span></td>
              <td data-label="Aksi">
                <div class="row-actions">
                  <a href="<?= e(rurl('mahasiswa/detail_pengajuan.php?id=' . $id)) ?>" class="btn btn-secondary btn-sm">Detail</a>
                  <?php if ($bisa_ubah): ?>
                    <a href="<?= e(rurl('mahasiswa/ubah_pengajuan.php?id=' . $id)) ?>" class="btn <?= $st === 'tolak' ? 'btn-danger' : 'btn-secondary' ?> btn-sm"><?= $st === 'tolak' ? 'Perbaiki' : 'Ubah' ?></a>
                  <?php endif; ?>
                  <?php if ($bisa_hapus): ?>
                    <form action="<?= e(rurl('aksi/hapus_pengajuan.php')) ?>" method="post" class="inline-delete-form">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
                      <button type="button" class="btn btn-secondary btn-sm" data-hapus-trigger>Hapus</button>
                      <span class="inline-delete-form" data-hapus-confirm hidden>
                        <span class="confirm-label">Hapus?</span>
                        <button type="submit" class="btn btn-danger btn-sm">Ya</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-hapus-batal>Batal</button>
                      </span>
                    </form>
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
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
