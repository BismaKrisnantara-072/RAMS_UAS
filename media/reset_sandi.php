<?php
declare(strict_types=1);

require_once __DIR__ . '/../pemeriksaan/cek_media.php';

$daftar = db_all(
    $koneksi,
    "SELECT r.id_reset, r.id_pengguna, r.surel, r.nomor_identitas, r.no_wa, r.status, r.sandi_sementara,
            r.dibuat_pada, r.diproses_pada, u.nama_lengkap, a.nama_lengkap AS nama_admin
     FROM permintaan_reset_sandi r
     JOIN pengguna u ON u.id_pengguna = r.id_pengguna
     LEFT JOIN pengguna a ON a.id_pengguna = r.diproses_oleh
     ORDER BY FIELD(r.status, 'menunggu', 'selesai', 'ditolak'), r.dibuat_pada DESC"
);

$judul_halaman = 'Pantau Reset Kata Sandi';
$subjudul_halaman = 'Verifikasi permintaan reset sandi mahasiswa dan kirim kata sandi sementara via WhatsApp aktif';
$menu_aktif = 'reset_sandi';

require __DIR__ . '/../komponen/kepala.php';
require __DIR__ . '/../komponen/navigasi.php';
?>
<article class="card">
  <div class="rail-head">
    <h2 class="rail-title">Permintaan Reset Kata Sandi</h2>
    <span class="row-meta tabular"><?= count($daftar) ?> permintaan</span>
  </div>

  <?php if ($daftar === []): ?>
    <div class="empty-state">
      <p>Belum ada permintaan reset kata sandi dari mahasiswa.</p>
    </div>
  <?php else: ?>
    <div class="table-wrap responsive-table">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>NIM</th>
            <th>WhatsApp Aktif</th>
            <th>Status</th>
            <th>Sandi Sementara</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $r): ?>
            <?php
            $status = (string) $r['status'];
            $badge_cls = 'badge-terkirim';
            $status_lbl = 'Menunggu';
            if ($status === 'selesai') {
                $badge_cls = 'badge-terbit';
                $status_lbl = 'Selesai';
            } elseif ($status === 'ditolak') {
                $badge_cls = 'badge-tolak';
                $status_lbl = 'Ditolak';
            }
            $wa_digits = preg_replace('/\D+/', '', (string) $r['no_wa']) ?? '';
            $wa_link = str_starts_with($wa_digits, '0') ? '62' . substr($wa_digits, 1) : $wa_digits;
            ?>
            <tr>
              <td data-label="Mahasiswa">
                <span class="row-title"><?= e($r['nama_lengkap']) ?></span>
                <span class="row-meta"><?= e($r['surel']) ?></span>
              </td>
              <td data-label="NIM" class="tabular"><?= e($r['nomor_identitas']) ?></td>
              <td data-label="WhatsApp Aktif" class="tabular">+<?= e($wa_link) ?></td>
              <td data-label="Status">
                <span class="badge <?= $badge_cls ?>"><?= $status_lbl ?></span>
              </td>
              <td data-label="Sandi Sementara" class="tabular">
                <?php if (!empty($r['sandi_sementara'])): ?>
                  <code><?= e($r['sandi_sementara']) ?></code>
                <?php elseif ($status === 'selesai'): ?>
                  <span class="row-meta">Sudah diganti mahasiswa</span>
                <?php else: ?>
                  <span class="row-meta">-</span>
                <?php endif; ?>
              </td>
              <td data-label="Aksi">
                <div class="row-actions">
                  <?php if ($status === 'menunggu'): ?>
                    <form action="<?= e(rurl('aksi/proses_reset_sandi.php')) ?>" method="post" style="display: inline;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_reset" value="<?= (int) $r['id_reset'] ?>">
                      <input type="hidden" name="aksi" value="terbitkan">
                      <button type="submit" class="btn btn-primary btn-sm">Terbitkan Sandi</button>
                    </form>
                    <form action="<?= e(rurl('aksi/proses_reset_sandi.php')) ?>" method="post" style="display: inline;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_reset" value="<?= (int) $r['id_reset'] ?>">
                      <input type="hidden" name="aksi" value="tolak">
                      <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                    </form>
                  <?php elseif ($status === 'selesai' && !empty($r['sandi_sementara'])): ?>
                    <?php
                    $pesan_wa = 'Halo ' . $r['nama_lengkap'] . ', permintaan reset kata sandi RAMS SI Undiksha Anda telah disetujui. Kata sandi sementara Anda: ' . $r['sandi_sementara'] . '. Segera masuk dan perbarui kata sandi melalui menu Profil Saya.';
                    ?>
                    <a href="https://wa.me/<?= e($wa_link) ?>?text=<?= rawurlencode($pesan_wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Kirim WA</a>
                  <?php else: ?>
                    <span class="row-meta"><?= !empty($r['diproses_pada']) ? e(format_tanggal_id($r['diproses_pada'])) : '-' ?></span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</article>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
