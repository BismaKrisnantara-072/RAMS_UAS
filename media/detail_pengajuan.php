<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$id_pengajuan = (int) ($_GET['id'] ?? 0);
$item = db_one(
    $koneksi,
    'SELECT p.*, u.nama_lengkap, u.nomor_identitas, u.surel
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.id_pengajuan = ?
     LIMIT 1',
    'i',
    [$id_pengajuan]
);

if (!$item) {
    set_flash('error', 'Data pengajuan tidak ditemukan.');
    alihkan('media/pengajuan.php');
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
$judul_halaman = 'Pemeriksaan Pengajuan';
$subjudul_halaman = 'Verifikasi kelayakan data, catat penolakan, atau simpan tautan publikasi';
$menu_aktif = 'pengajuan';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<div class="card" style="padding: 14px 18px;">
  <div class="toolbar" style="margin-bottom: 0;">
    <a href="<?= e(rurl('media/pengajuan.php')) ?>" class="btn btn-secondary btn-sm">Kembali ke Daftar Pengajuan</a>
    <a href="<?= e(rurl('media/dasbor.php')) ?>" class="btn btn-secondary btn-sm">Ke Dasbor Media</a>
  </div>
</div>

<div class="split-detail">
  <div class="stack-gap">
    <article class="card">
      <div class="rail-head" style="padding-bottom: 12px; border-bottom: 1px solid var(--border); margin-bottom: 16px;">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin: 0;"><?= e($item['judul']) ?></h2>
        <span class="badge badge-<?= e($st) ?>"><?= e(STATUS_LABEL[$st] ?? $st) ?></span>
      </div>

      <dl class="dl-grid">
        <div class="dl-item">
          <dt>Pengusul</dt>
          <dd class="tabular"><?= e($item['nama_lengkap']) ?><?= !empty($item['nomor_identitas']) ? ' (NIM ' . e($item['nomor_identitas']) . ')' : '' ?></dd>
        </div>
        <div class="dl-item">
          <dt>Surel Pengusul</dt>
          <dd><?= e($item['surel']) ?></dd>
        </div>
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
      <h2 class="section-heading">Tautan Publikasi Tercatat</h2>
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
      <h2 class="section-heading">Riwayat Verifikasi</h2>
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

  <aside class="card sticky-panel" aria-label="Panel Keputusan Tim Media">
    <h2 class="section-heading">Tindakan Tim Media</h2>

    <?php if ($st === 'terkirim'): ?>
      <div class="tabs" role="tablist" aria-label="Pilih tindakan verifikasi">
        <button type="button" role="tab" id="tab-pub" class="tab-btn" data-tab-target="panel-pub" aria-selected="true" aria-controls="panel-pub">Catat Publikasi</button>
        <button type="button" role="tab" id="tab-tolak" class="tab-btn" data-tab-target="panel-tolak" aria-selected="false" aria-controls="panel-tolak">Tolak Pengajuan</button>
      </div>

      <div id="panel-pub" role="tabpanel" aria-labelledby="tab-pub">
        <form action="<?= e(rurl('aksi/simpan_publikasi.php')) ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan ?>">
          <div class="field">
            <label for="p-media">Media Publikasi <span class="req" aria-hidden="true">*</span></label>
            <select id="p-media" name="media_publikasi" class="input" required>
              <?php foreach (MEDIA_LABEL as $kode => $lbl): ?>
                <option value="<?= e($kode) ?>"><?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="p-url">URL Publikasi <span class="req" aria-hidden="true">*</span></label>
            <input type="url" id="p-url" name="tautan_publikasi" class="input" maxlength="500" placeholder="https://www.instagram.com/p/..." required>
          </div>
          <div class="field">
            <label for="p-tanggal">Tanggal Publikasi <span class="req" aria-hidden="true">*</span></label>
            <input type="date" id="p-tanggal" name="diterbitkan_pada" class="input tabular" value="<?= e(date('Y-m-d')) ?>" required>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan &amp; Terbitkan</button>
        </form>
      </div>

      <div id="panel-tolak" role="tabpanel" aria-labelledby="tab-tolak" hidden>
        <form action="<?= e(rurl('aksi/tolak_pengajuan.php')) ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan ?>">
          <div class="field">
            <label for="r-alasan">Alasan Penolakan <span class="req" aria-hidden="true">*</span></label>
            <textarea id="r-alasan" name="catatan" placeholder="Jelaskan data yang kurang atau perlu diperbaiki mahasiswa." required></textarea>
          </div>
          <button type="submit" class="btn btn-danger" style="width: 100%;">Tolak Pengajuan</button>
        </form>
      </div>
    <?php elseif ($st === 'terbit'): ?>
      <p class="field-hint" style="margin: 0 0 14px;">Pengajuan sudah berstatus <strong>Terbit</strong>. Anda dapat menambahkan tautan publikasi tambahan pada kanal lain.</p>
      <form action="<?= e(rurl('aksi/simpan_publikasi.php')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan ?>">
        <div class="field">
          <label for="p-media">Media Publikasi <span class="req" aria-hidden="true">*</span></label>
          <select id="p-media" name="media_publikasi" class="input" required>
            <?php foreach (MEDIA_LABEL as $kode => $lbl): ?>
              <option value="<?= e($kode) ?>"><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="p-url">URL Publikasi Tambahan <span class="req" aria-hidden="true">*</span></label>
          <input type="url" id="p-url" name="tautan_publikasi" class="input" maxlength="500" placeholder="https://is.undiksha.ac.id/..." required>
        </div>
        <div class="field">
          <label for="p-tanggal">Tanggal Publikasi <span class="req" aria-hidden="true">*</span></label>
          <input type="date" id="p-tanggal" name="diterbitkan_pada" class="input tabular" value="<?= e(date('Y-m-d')) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Tambah Tautan Publikasi</button>
      </form>
    <?php else: ?>
      <div class="alert alert-danger" style="margin-bottom: 0;">
        <div>
          <span class="alert-title">Menunggu Perbaikan Mahasiswa</span>
          <span class="alert-text">Pengajuan berstatus Tolak. Keputusan baru dapat dilakukan setelah mahasiswa memperbaiki dan mengirim ulang.</span>
        </div>
      </div>
    <?php endif; ?>
  </aside>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
