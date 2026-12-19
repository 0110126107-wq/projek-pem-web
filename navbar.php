<?php
// Daftar menu navigasi di array, ditampilkan dengan foreach
$nav = [
    "index"   => ["Home",       "index.php"],
    "about"   => ["About Us",   "about.php"],
    "menu"    => ["Menu pesanan",       "menu.php"],
    "pesan"   => ["Hitung Pesanan", "pesan.php"],
    "contact" => ["Contact Us", "contact.php"],
];
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-kopi sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">☕ <?= $nama_situs ?></a>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav ms-auto">
        <?php foreach ($nav as $kode => [$label, $url]): ?>
          <li class="nav-item">
            <a class="nav-link <?= ($halaman_aktif === $kode) ? 'active fw-bold' : '' ?>" href="<?= $url ?>"><?= $label ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
