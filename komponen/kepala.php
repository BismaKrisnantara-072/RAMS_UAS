<?php
declare(strict_types=1);

$judul_tab = isset($judul_halaman) ? $judul_halaman . ' | RAMS SI Undiksha' : 'RAMS | Sistem Informasi Undiksha';
$deskripsi_meta = $deskripsi_halaman ?? 'Sistem Pengelolaan Rekognisi dan Prestasi Mahasiswa Program Studi S1 Sistem Informasi Universitas Pendidikan Ganesha.';
$ver_css = (string) (@filemtime(dirname(__DIR__) . '/aset/css/gaya.css') ?: '1');
$ver_logo = (string) (@filemtime(dirname(__DIR__) . '/aset/img/logo-si.png') ?: '1');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($deskripsi_meta) ?>">
  <title><?= e($judul_tab) ?></title>
  <link rel="icon" type="image/png" href="<?= e(rurl('aset/img/logo-si.png') . '?v=' . $ver_logo) ?>">
  <link rel="apple-touch-icon" href="<?= e(rurl('aset/img/logo-si.png') . '?v=' . $ver_logo) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(rurl('aset/css/gaya.css') . '?v=' . $ver_css) ?>">
</head>
<body>
<a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>
