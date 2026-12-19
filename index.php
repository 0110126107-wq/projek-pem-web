<?php
$judul_halaman = "Home";
$halaman_aktif = "index";
include 'includes/header.php';

// Konten dinamis: tanggal hari ini (Bahasa Indonesia)
$hari  = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
$bulan = [1=>"Januari","Februari","Maret","April","Mei","Juni","Juli",
"Agustus","September","Oktober","November","Desember"];
$tanggal = $hari[date('w')] . ", " . date('j') . " " . $bulan[(int)date('n')] . " " . date('Y');

// Kondisi if: status buka/tutup berdasarkan jam sekarang
$jam = (int) date('G');
if ($jam >= $jam_buka && $jam < $jam_tutup) {
    $status = "BUKA SEKARANG";  $warna = "success";
} else {
    $status = "SEDANG TUTUP";   $warna = "danger";
}
?>

<header class="hero text-white text-center d-flex align-items-center">
  <div class="container py-5">
    <span class="badge bg-<?= $warna ?> mb-3 fs-6"><?= $status ?></span>
    <p class="mb-2"><?= $tanggal ?></p>
    <h1 class="display-4 fw-bold">Selamat Datang di <?= $nama_situs ?></h1>
    <p class="lead mb-4">Kopi hangat, suasana tenang, dan tempat nyaman untuk bercerita.</p>
    <a href="menu.php" class="btn btn-warning btn-lg me-2 mb-2">Lihat Menu</a>
    <a href="pesan.php" class="btn btn-outline-light btn-lg mb-2">Hitung Pesanan</a>
  </div>
</header>

<main class="container my-5">
  <!-- Selayang pandang -->
  <div class="row g-4 mb-5">
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
      <h5 class="card-title">🎯 Tema</h5>
      <p class="card-text"
      >Profil dan katalog menu sebuah coffee shop lokal yang 
      mengutamakan kopi berkualitas dengan harga bersahabat.</p>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
      <h5 class="card-title">🚀 Tujuan</h5>
      <p class="card-text"
      >Memperkenalkan kafe, menampilkan menu, dan memudahkan pelanggan 
      menghitung estimasi pesanan.</p>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
      <h5 class="card-title">📚 Isi Situs</h5>
      <ul class="mb-0">
        <li>About Us: tim pembuat</li>
        <li>Menu: cari &amp; filter</li>
        <li>Hitung Pesanan</li>
        <li>Contact Us: kirim komentar</li>
      </ul>
    </div></div></div>
  </div>

  <!-- Menu favorit: foreach + if pada array -->
  <h2 class="text-center mb-4">⭐ Menu Favorit</h2>
  <div class="row g-4">
    <?php foreach ($menu_kafe as $m): ?>
      <?php if ($m['favorit']): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/<?= htmlspecialchars($m['gambar']) 
            ?>" class="card-img-top" alt="<?= htmlspecialchars($m['nama']) ?>">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($m['nama']) ?></h5>
              <p class="card-text"><?= htmlspecialchars($m['deskripsi']) ?></p>
              <p class="fw-bold text-kopi mb-0"><?= rupiah($m['harga']) ?></p>
            </div>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
