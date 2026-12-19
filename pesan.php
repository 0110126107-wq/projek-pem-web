<?php
$judul_halaman = "Hitung Pesanan";
$halaman_aktif = "pesan";
include 'includes/header.php';

$dikirim = ($_SERVER['REQUEST_METHOD'] === 'POST');
$pesanan = [];
$total   = 0;

if ($dikirim) {
    // Ambil jumlah tiap menu dari $_POST, hitung subtotal
    foreach ($menu_kafe as $m) {
        $qty = (int) ($_POST['qty'][$m['id']] ?? 0);
        if ($qty > 0) {
            $subtotal = $qty * $m['harga'];
            $pesanan[] = ["nama" => $m['nama'], "qty" => $qty, 
            "harga" => $m['harga'], "subtotal" => $subtotal];
            $total += $subtotal;
        }
    }
    // Diskon 10% jika total >= Rp 100.000
    $diskon = ($total >= 100000) ? $total * 0.10 : 0;
    $bayar  = $total - $diskon;
}
?>
<main class="container my-5">
  <h1 class="text-center mb-2">Hitung Pesanan</h1>
  <p class="text-center text-muted mb-4"
  >Isi jumlah menu, lalu lihat total bayarnya. Diskon 10% untuk belanja Rp 100.000 ke atas!</p>

  <?php if ($dikirim): ?>
    <?php if (count($pesanan) > 0): ?>
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-kopi text-white">🧾 Rincian Pesanan</div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Menu</th><th class="text-center">Jumlah</th><th 
            class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
              <?php foreach ($pesanan as $p): ?>
                <tr>
                  <td><?= htmlspecialchars($p['nama']) ?></td>
                  <td class="text-center"><?= $p['qty'] ?></td>
                  <td class="text-end"><?= rupiah($p['harga']) ?></td>
                  <td class="text-end"><?= rupiah($p['subtotal']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr><td colspan="3" class="text-end">Total</td><td class="text-end">
                <?= rupiah($total) ?></td></tr>
              <?php if ($diskon > 0): ?>
                <tr class="text-success"><td colspan="3" class="text-end">Diskon 10%</td><td 
                class="text-end">- <?= rupiah($diskon) ?></td></tr>
              <?php endif; ?>
              <tr class="fw-bold fs-5"><td colspan="3" class="text-end">Total Bayar</td><td 
              class="text-end"><?= rupiah($bayar) ?></td></tr>
            </tfoot>
          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-warning text-center"
      >Kamu belum memilih menu apa pun. Isi jumlah minimal 1.</div>
    <?php endif; ?>
  <?php endif; ?>

  <form method="post">
    <div class="row g-3">
      <?php foreach ($menu_kafe as $m): ?>
        <div class="col-12 col-md-6">
          <div class="card shadow-sm"><div class="card-body d-flex justify-content-between 
          align-items-center">
            <div>
              <h6 class="mb-0"><?= htmlspecialchars($m['nama']) ?></h6>
              <small class="text-muted"><?= rupiah($m['harga']) ?></small>
            </div>
            <input type="number" min="0" max="50" class="form-control text-center" 
            style="width:90px"
                   name="qty[<?= $m['id'] ?>]" value="<?= (int) ($_POST['qty'][$m['id']] ?? 0) 
                   ?>" aria-label="Jumlah <?= htmlspecialchars($m['nama']) ?>">
          </div></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
      <button type="submit" class="btn btn-kopi btn-lg">Hitung Total</button>
      <a href="pesan.php" class="btn btn-outline-secondary btn-lg">Reset</a>
    </div>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
