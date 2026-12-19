<?php
$judul_halaman = "Contact Us";
$halaman_aktif = "contact";
include 'includes/header.php';

$nama = $komentar = "";
$error = [];
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? "");
    $komentar = trim($_POST['komentar'] ?? "");

    // Validasi isian kosong
    if ($nama === "")     { $error[] = "Nama tidak boleh kosong."; }
    if ($komentar === "") { $error[] = "Komentar tidak boleh kosong."; }

    if (count($error) === 0) { $sukses = true; }
}
?>
<main class="container my-5" style="max-width: 700px;">
  <h1 class="text-center mb-2">Hubungi Kami</h1>
  <p class="text-center text-muted mb-4">
    📍 Jl. Pakansari, kabupaten bogor &middot; 📞 0895-3329-42131</p>

  <?php if ($sukses): ?>
    <div class="alert alert-success">
      <h5 class="alert-heading">Terima kasih, komentar kamu sudah kami terima! ☕</h5>
      <hr>
      <p class="mb-1"><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
      <p class="mb-0"><strong>Komentar:</strong><br><?= nl2br(htmlspecialchars($komentar)) ?></p>
    </div>
    <div class="text-center">
      <a href="contact.php" class="btn btn-kopi">Kirim komentar lain</a></div>

  <?php else: ?>
    <?php if (count($error) > 0): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($error as $e): ?><li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="card card-body shadow-sm">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="
        <?= htmlspecialchars($nama) ?>" placeholder="Nama lengkap kamu">
      </div>
      <div class="mb-3">
        <label for="komentar" class="form-label">Komentar</label>
        <textarea class="form-control" id="komentar" name="komentar" rows="5" 
        placeholder="Tulis kesan, saran, atau pertanyaan..."><?= htmlspecialchars($komentar) 
        ?></textarea>
      </div>
      <button type="submit" class="btn btn-kopi">Kirim</button>
    </form>
  <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
