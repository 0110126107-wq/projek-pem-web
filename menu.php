<?php
$judul_halaman = "Menu";
$halaman_aktif = "menu";
include 'includes/header.php';

// Input filter dari URL ($_GET)
$kategori = $_GET['kategori'] ?? "Semua";
$cari     = trim($_GET['q'] ?? "");

// Daftar kategori unik dari array
$daftar_kategori = ["Semua"];
foreach ($menu_kafe as $m) {
    if (!in_array($m['kategori'], $daftar_kategori)) {
        $daftar_kategori[] = $m['kategori'];
    }
}

// Saring data sesuai kategori & kata kunci
$hasil = [];
foreach ($menu_kafe as $m) {
    $cocok_kat  = ($kategori === "Semua" || $m['kategori'] === $kategori);
    $cocok_cari = ($cari === "" || stripos($m['nama'] . " " . 
    $m['deskripsi'], $cari) !== false);
    if ($cocok_kat && $cocok_cari) {
        $hasil[] = $m;
    }
}
?>
<main class="container my-5">
  <h1 class="text-center mb-4">Menu Kami</h1>

  <form method="get" class="row g-2 justify-content-center mb-4">
    <div class="col-12 col-md-5">
      <input type="text" name="q" class="form-control" 
      placeholder="Cari menu..." value="<?= htmlspecialchars($cari) ?>">
    </div>
    <div class="col-8 col-md-3">
      <select name="kategori" class="form-select">
        <?php foreach ($daftar_kategori as $kat): ?>
          <option value="<?= htmlspecialchars($kat) ?>" 
          <?= ($kat === $kategori) ? 'selected' : '' ?>><?= htmlspecialchars($kat) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-4 col-md-2 d-grid">
      <button class="btn btn-kopi" type="submit">Cari</button>
    </div>
  </form>

  <p class="text-center text-muted">Menampilkan <strong><?= count($hasil) ?></strong> menu.</p>

  <div class="row g-4">
    <?php foreach ($hasil as $m): ?>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="assets/img/<?= htmlspecialchars($m['gambar']) 
          ?>" class="card-img-top" alt="<?= htmlspecialchars($m['nama']) ?>">
          <div class="card-body">
            <span class="badge bg-warning text-dark mb-2"><?= 
            htmlspecialchars($m['kategori']) ?></span>
            <h5 class="card-title"><?= htmlspecialchars($m['nama']) ?></h5>
            <p class="card-text small"><?= htmlspecialchars($m['deskripsi']) ?></p>
          </div>
          <div class="card-footer fw-bold text-kopi"><?= rupiah($m['harga']) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (count($hasil) === 0): ?>
    <div class="alert alert-warning text-center mt-4"
    >Menu tidak ditemukan. Coba kata kunci lain.</div>
  <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
