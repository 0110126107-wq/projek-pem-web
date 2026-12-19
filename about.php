<?php
$judul_halaman = "About Us";
$halaman_aktif = "about";
include 'includes/header.php';
?>
<main class="container my-5">
  <h1 class="text-center mb-2">Tim Pembuat</h1>
  <p class="text-center text-muted mb-5">Kenali anggota kelompok yang membuat situs 
    <?= $nama_situs ?>.</p>

  <div class="row g-4 justify-content-center">
    <!-- foreach: satu kartu per anggota -->
    <?php foreach ($anggota as $a): ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 text-center shadow-sm">
          <img src="assets/img/<?= htmlspecialchars($a['foto']) 
          ?>" class="card-img-top foto-anggota" alt="Foto <?= htmlspecialchars($a['nama']) ?>">
          <div class="card-body">
            <h5 class="card-title mb-1"><?= htmlspecialchars($a['nama']) ?></h5>
            <p class="text-muted mb-2">NIM: <?= htmlspecialchars($a['nim']) ?></p>
            <span class="badge bg-kopi"><?= htmlspecialchars($a['peran']) ?></span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
