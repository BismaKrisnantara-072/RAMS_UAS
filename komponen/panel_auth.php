<?php
declare(strict_types=1);
?>
<div class="auth-shell">
  <aside class="auth-brand-panel" aria-label="Identitas Sistem RAMS">
    <div>
      <a href="<?= e(rurl('index.php')) ?>" class="brand-lockup" style="text-decoration: none;">
        <img src="<?= e(rurl('aset/img/logo-si.png')) ?>" alt="Logo Program Studi S1 Sistem Informasi Undiksha" width="52" height="52" class="brand-logo">
        <div>
          <span class="brand-title">RAMS</span>
          <span class="brand-sub">S1 Sistem Informasi Undiksha</span>
        </div>
      </a>
      <p class="auth-headline">Sistem Pengelolaan <em>Rekognisi dan Prestasi</em></p>
      <p class="auth-desc">
        Pendataan prestasi akademik dan nonakademik mahasiswa hingga dokumentasi publikasi resmi oleh Tim Media program studi.
      </p>
    </div>

    <div>
      <div class="auth-bento">
        <figure class="auth-tile auth-tile--hero">
          <img src="<?= e(rurl('aset/img/auth-feat-yesc.webp')) ?>" alt="Delegasi YESC 2026 S1 Sistem Informasi Undiksha" width="720" height="840">
          <figcaption class="auth-tile-cap">
            <span class="auth-tile-tag">Nasional</span>
            <strong class="auth-tile-title">Gold Medal YESC 2026</strong>
          </figcaption>
        </figure>
        <figure class="auth-tile">
          <img src="<?= e(rurl('aset/img/auth-feat-iyeea.webp')) ?>" alt="Delegasi IYEEA 2026 S1 Sistem Informasi Undiksha" width="720" height="400">
          <figcaption class="auth-tile-cap">
            <span class="auth-tile-tag">Esai Nasional</span>
            <strong class="auth-tile-title">Top 30 Finalis IYEEA</strong>
          </figcaption>
        </figure>
        <figure class="auth-tile">
          <img src="<?= e(rurl('aset/img/auth-feat-itcc.webp')) ?>" alt="Tim UX Design ITCC Udayana 2026" width="720" height="400">
          <figcaption class="auth-tile-cap">
            <span class="auth-tile-tag">UX Design</span>
            <strong class="auth-tile-title">5 Besar ITCC Udayana</strong>
          </figcaption>
        </figure>
      </div>
      <div class="auth-brand-foot">
        <span>Program Studi S1 Sistem Informasi</span>
        <span>@is_undiksha</span>
      </div>
    </div>
  </aside>

  <main id="konten-utama" class="auth-form-panel">
    <div class="auth-top-actions" style="justify-content: flex-start;">
      <a href="<?= e(rurl('index.php')) ?>" class="btn btn-secondary btn-sm">Beranda Publik</a>
    </div>
