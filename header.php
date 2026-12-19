<?php
// Header dipakai semua halaman. Halaman mengisi $judul_halaman & $halaman_aktif sebelum include.
require_once __DIR__ . '/data.php';
$judul_halaman = $judul_halaman ?? "Beranda";
$halaman_aktif = $halaman_aktif ?? "index";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul_halaman) ?> | <?= $nama_situs ?></title>
  <!-- Bootstrap 5 (satu-satunya framework CSS) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/navbar.php'; ?>
