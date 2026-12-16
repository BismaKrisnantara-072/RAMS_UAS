<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_autentikasi.php';
wajib_mahasiswa();

$id_user = (int) pengguna_saat_ini()['id_pengguna'];
$id_pengajuan = (int) ($_GET['id'] ?? 0);

$item = db_one(
    $koneksi,
    'SELECT p.*,
            (SELECT COUNT(*) FROM riwayat_verifikasi rv WHERE rv.id_pengajuan = p.id_pengajuan) AS jml_riwayat
     FROM pengajuan p
     WHERE p.id_pengajuan = ? AND p.id_pengguna = ?
     LIMIT 1',
    'ii',
    [$id_pengajuan, $id_user]
);

if (!$item) {
    set_flash('error', 'Data pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}

$riwayat = db_all(
    $koneksi,
    'SELECT rv.*, u.nama_lengkap AS nama_pemeriksa
     FROM riwayat_verifikasi rv
     JOIN pengguna u ON u.id_pengguna = rv.id_pemeriksa
     WHERE rv.id_pengajuan = ?
     ORDER BY rv.diperiksa_pada DESC, rv.id_verifikasi DESC',
    'i',
    [$id_pengajuan]
);

$publikasi = db_all(
    $koneksi,
    'SELECT pb.*, u.nama_lengkap AS nama_penerbit
     FROM publikasi pb
     JOIN pengguna u ON u.id_pengguna = pb.id_penerbit
     WHERE pb.id_pengajuan = ?
     ORDER BY pb.diterbitkan_pada DESC, pb.id_publikasi DESC',
    'i',
    [$id_pengajuan]
);

$st = $item['status'];
$bisa_ubah = ($st === 'tolak') || ($st === 'terkirim' && (int) $item['jml_riwayat'] === 0);

$judul_halaman = 'Detail Pengajuan Saya';
$subjudul_halaman = 'Rincian prestasi, riwayat pemeriksaan, dan tautan publikasi';
$menu_aktif = 'pengajuan';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="split-detail split-detail--single">
  <div class="stack-gap">
    <div class="card" style="padding: 14px 18px;">
      <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="btn btn-secondary btn-sm">Kembali ke Pengajuan Saya</a>
        <?php if ($bisa_ubah): ?>
          <a href="<?= e(rurl('mahasiswa/ubah_pengajuan.php?id=' . $id_pengajuan)) ?>" class="btn <?= $st === 'tolak' ? 'btn-danger' : 'btn-primary' ?> btn-sm"><?= $st === 'tolak' ? 'Perbaiki &amp; Kirim Ulang' : 'Ubah Pengajuan' ?></a>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($st === 'tolak' && !empty($riwayat[0]['catatan'])): ?>
      <div class="alert alert-danger" role="region" aria-label="Catatan Penolakan">
        <div>
          <span class="alert-title">Pengajuan Ditolak Tim Media</span>
          <span class="alert-text"><?= e($riwayat[0]['catatan']) ?></span>
        </div>
      </div>
    <?php endif; ?>

    <article class="card">
      <div class="rail-head" style="padding-bottom: 12px; border-bottom: 1px solid var(--border); margin-bottom: 16px;">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin: 0;"><?= e($item['judul']) ?></h2>
        <span class="badge badge-<?= e($st) ?>"><?= e(STATUS_LABEL[$st] ?? $st) ?></span>
      </div>

      <dl class="dl-grid">
        <div class="dl-item">
          <dt>Kategori &amp; Subkategori</dt>
          <dd><?= $item['kategori'] === 'akademik' ? 'Akademik' : 'Nonakademik' ?> (<?= e($item['subkategori']) ?>)</dd>
        </div>
        <div class="dl-item">
          <dt>Tingkat &amp; Capaian</dt>
          <dd><?= e(TINGKAT_LABEL[$item['tingkat_kegiatan']] ?? $item['tingkat_kegiatan']) ?> · <?= e($item['capaian']) ?></dd>
        </div>
        <div class="dl-item">
          <dt>Nama Kegiatan</dt>
          <dd><?= e($item['nama_kegiatan']) ?></dd>
        </div>
        <div class="dl-item">
          <dt>Penyelenggara</dt>
          <dd><?= e($item['penyelenggara']) ?></dd>
        </div>
        <div class="dl-item">
          <dt>Tanggal &amp; Lokasi</dt>
          <dd class="tabular"><?= e(format_tanggal_id($item['tanggal_kegiatan'])) ?><?= !empty($item['lokasi']) ? ' · ' . e($item['lokasi']) : '' ?></dd>
        </div>
        <div class="dl-item">
          <dt>Dikirim Pada</dt>
          <dd class="tabular"><?= e(format_waktu_id($item['dibuat_pada'])) ?></dd>
        </div>
        <div class="dl-item dl-item--full">
          <dt>Deskripsi</dt>
          <dd><?= nl2br(e($item['deskripsi'])) ?></dd>
        </div>
        <div class="dl-item dl-item--full">
          <dt>Tautan Bukti Pendukung</dt>
          <dd>
            <?php if (!empty($item['tautan_bukti'])): ?>
              <a href="<?= e($item['tautan_bukti']) ?>" target="_blank" rel="noopener noreferrer" class="link-external"><?= e($item['tautan_bukti']) ?></a>
            <?php else: ?>
              <span class="row-meta">Tidak ada tautan bukti dilampirkan.</span>
            <?php endif; ?>
          </dd>
        </div>
      </dl>
    </article>

    <article class="card">
      <h2 class="section-heading">Tautan Publikasi Resmi</h2>
      <?php if ($publikasi === []): ?>
        <p class="row-meta" style="margin: 0;">Belum ada tautan publikasi tercatat.</p>
      <?php else: ?>
        <ul class="timeline">
          <?php foreach ($publikasi as $pub): ?>
            <li class="timeline-item">
              <div class="timeline-head">
                <strong><?= e(MEDIA_LABEL[$pub['media_publikasi']] ?? $pub['media_publikasi']) ?></strong>
                <span class="row-meta tabular"><?= e(format_tanggal_id($pub['diterbitkan_pada'])) ?> · oleh <?= e($pub['nama_penerbit']) ?></span>
              </div>
              <a href="<?= e($pub['tautan_publikasi']) ?>" target="_blank" rel="noopener noreferrer" class="link-external"><?= e($pub['tautan_publikasi']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </article>

    <article class="card">
      <h2 class="section-heading">Riwayat Verifikasi Tim Media</h2>
      <?php if ($riwayat === []): ?>
        <p class="row-meta" style="margin: 0;">Belum ada riwayat keputusan Tim Media.</p>
      <?php else: ?>
        <ul class="timeline">
          <?php foreach ($riwayat as $rv): ?>
            <li class="timeline-item">
              <div class="timeline-head">
                <span class="badge badge-<?= e($rv['keputusan']) ?>"><?= e(STATUS_LABEL[$rv['keputusan']] ?? $rv['keputusan']) ?></span>
                <span class="row-meta tabular"><?= e($rv['nama_pemeriksa']) ?> · <?= e(format_waktu_id($rv['diperiksa_pada'])) ?></span>
              </div>
              <div><?= !empty($rv['catatan']) ? nl2br(e($rv['catatan'])) : 'Tanpa catatan tambahan.' ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </article>
  </div>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
