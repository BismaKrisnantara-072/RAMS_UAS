<?php
declare(strict_types=1);

$nilai = $nilai ?? [];
$galat = $galat ?? [];
$action_url = $action_url ?? 'aksi/simpan_pengajuan.php';
$tombol_submit = $tombol_submit ?? 'Kirim Pengajuan';
$id_pengajuan = $id_pengajuan ?? 0;

$val = static function (string $kunci) use ($nilai): string {
    return (string) ($nilai[$kunci] ?? '');
};
$err = static function (string $kunci) use ($galat): string {
    return (string) ($galat[$kunci] ?? '');
};
?>
<?php if ($galat !== []): ?>
  <div class="alert alert-danger" role="alert">
    <span class="alert-text">Periksa kembali kolom yang masih belum sesuai sebelum menyimpan.</span>
  </div>
<?php endif; ?>

<form action="<?= e(rurl($action_url)) ?>" method="post" novalidate>
  <?= csrf_field() ?>
  <?php if ($id_pengajuan > 0): ?>
    <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan ?>">
  <?php endif; ?>

  <div class="form-section">
    <h2 class="form-section-title">Informasi Prestasi</h2>
    <div class="form-grid">
      <div class="field col-span-2">
        <label for="f-judul">Judul Prestasi <span class="req" aria-hidden="true">*</span></label>
        <input type="text" id="f-judul" name="judul" class="input<?= $err('judul') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('judul')) ?>" maxlength="255" placeholder="Contoh: Juara 1 Lomba Desain UI/UX Nasional" required>
        <?php if ($err('judul') !== ''): ?><span class="field-error"><?= e($err('judul')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-kategori">Kategori <span class="req" aria-hidden="true">*</span></label>
        <select id="f-kategori" name="kategori" class="input<?= $err('kategori') !== '' ? ' is-invalid' : '' ?>" required>
          <option value="">Pilih kategori</option>
          <option value="akademik"<?= $val('kategori') === 'akademik' ? ' selected' : '' ?>>Akademik</option>
          <option value="nonakademik"<?= $val('kategori') === 'nonakademik' ? ' selected' : '' ?>>Nonakademik</option>
        </select>
        <?php if ($err('kategori') !== ''): ?><span class="field-error"><?= e($err('kategori')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-subkategori">Subkategori <span class="req" aria-hidden="true">*</span></label>
        <select id="f-subkategori" name="subkategori" class="input<?= $err('subkategori') !== '' ? ' is-invalid' : '' ?>" data-subkategori="<?= e(json_encode(KATEGORI_SUBKATEGORI, JSON_UNESCAPED_UNICODE)) ?>" data-terpilih="<?= e($val('subkategori')) ?>" required>
          <option value="">Pilih kategori terlebih dahulu</option>
        </select>
        <?php if ($err('subkategori') !== ''): ?><span class="field-error"><?= e($err('subkategori')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-tingkat">Tingkat Kegiatan <span class="req" aria-hidden="true">*</span></label>
        <select id="f-tingkat" name="tingkat_kegiatan" class="input<?= $err('tingkat_kegiatan') !== '' ? ' is-invalid' : '' ?>" required>
          <option value="">Pilih tingkat kegiatan</option>
          <?php foreach (TINGKAT_LABEL as $kode => $label): ?>
            <option value="<?= e($kode) ?>"<?= $val('tingkat_kegiatan') === $kode ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if ($err('tingkat_kegiatan') !== ''): ?><span class="field-error"><?= e($err('tingkat_kegiatan')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-capaian">Capaian <span class="req" aria-hidden="true">*</span></label>
        <input type="text" id="f-capaian" name="capaian" class="input<?= $err('capaian') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('capaian')) ?>" maxlength="150" placeholder="Contoh: Juara I / Top 5 Finalis" required>
        <?php if ($err('capaian') !== ''): ?><span class="field-error"><?= e($err('capaian')) ?></span><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="form-section">
    <h2 class="form-section-title">Detail Kegiatan</h2>
    <div class="form-grid">
      <div class="field">
        <label for="f-kegiatan">Nama Kegiatan <span class="req" aria-hidden="true">*</span></label>
        <input type="text" id="f-kegiatan" name="nama_kegiatan" class="input<?= $err('nama_kegiatan') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('nama_kegiatan')) ?>" maxlength="255" placeholder="Contoh: ITCC Udayana 2026" required>
        <?php if ($err('nama_kegiatan') !== ''): ?><span class="field-error"><?= e($err('nama_kegiatan')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-penyelenggara">Penyelenggara <span class="req" aria-hidden="true">*</span></label>
        <input type="text" id="f-penyelenggara" name="penyelenggara" class="input<?= $err('penyelenggara') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('penyelenggara')) ?>" maxlength="150" placeholder="Contoh: Universitas Udayana" required>
        <?php if ($err('penyelenggara') !== ''): ?><span class="field-error"><?= e($err('penyelenggara')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-tanggal">Tanggal Kegiatan <span class="req" aria-hidden="true">*</span></label>
        <input type="date" id="f-tanggal" name="tanggal_kegiatan" class="input tabular<?= $err('tanggal_kegiatan') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('tanggal_kegiatan')) ?>" required>
        <?php if ($err('tanggal_kegiatan') !== ''): ?><span class="field-error"><?= e($err('tanggal_kegiatan')) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label for="f-lokasi">Lokasi (Opsional)</label>
        <input type="text" id="f-lokasi" name="lokasi" class="input<?= $err('lokasi') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('lokasi')) ?>" maxlength="150" placeholder="Contoh: Denpasar / Daring">
        <?php if ($err('lokasi') !== ''): ?><span class="field-error"><?= e($err('lokasi')) ?></span><?php endif; ?>
      </div>

      <div class="field col-span-2">
        <label for="f-deskripsi">Deskripsi / Keterangan <span class="req" aria-hidden="true">*</span></label>
        <textarea id="f-deskripsi" name="deskripsi" class="<?= $err('deskripsi') !== '' ? 'is-invalid' : '' ?>" placeholder="Tuliskan ringkasan peran tim, karya, atau detail capaian." required><?= e($val('deskripsi')) ?></textarea>
        <?php if ($err('deskripsi') !== ''): ?><span class="field-error"><?= e($err('deskripsi')) ?></span><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="form-section">
    <h2 class="form-section-title">Bukti Pendukung</h2>
    <div class="field" style="margin-bottom: 0;">
      <label for="f-bukti">Tautan Bukti Pendukung (URL Opsional)</label>
      <input type="url" id="f-bukti" name="tautan_bukti" class="input<?= $err('tautan_bukti') !== '' ? ' is-invalid' : '' ?>" value="<?= e($val('tautan_bukti')) ?>" maxlength="500" placeholder="https://drive.google.com/...">
      <span class="field-hint">Tanpa unggah berkas. Masukkan tautan sertifikat atau pengumuman resmi bila ada.</span>
      <?php if ($err('tautan_bukti') !== ''): ?><span class="field-error"><?= e($err('tautan_bukti')) ?></span><?php endif; ?>
    </div>
  </div>

  <div class="form-actions">
    <a href="<?= e(rurl('mahasiswa/pengajuan.php')) ?>" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary"><?= e($tombol_submit) ?></button>
  </div>
</form>
