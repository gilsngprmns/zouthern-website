<?php
require "koneksi.php";
session_start();

if (!isset($_GET['id'])) {
    header("Location: katalog.php");
    exit;
}

$id_produk = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id_produk");
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}

$img = (!empty($produk['foto']) && file_exists(__DIR__ . '/admin/' . $produk['foto']))
    ? 'admin/' . $produk['foto']
    : 'admin/upload/default.jpg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Produk - <?= htmlspecialchars($produk['nama']) ?></title>
  <link rel="stylesheet" href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { background-color: #f9f9f9; }
    .product-img { max-height: 450px; object-fit: cover; border-radius: 10px; }
    .size-option { margin-right: 15px; }
    .navbar { margin-bottom: 30px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="katalog.php">Zouthern Hemisphere</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link">👋 Hai, <?= htmlspecialchars($_SESSION['user']['nama']) ?></a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row">
    <div class="col-md-6 text-center">
      <img src="<?= $img ?>" class="img-fluid product-img" alt="<?= htmlspecialchars($produk['nama']) ?>">
    </div>
    <div class="col-md-6">
      <h2><?= htmlspecialchars($produk['nama']) ?></h2>
      <p class="text-muted">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
      <p><?= nl2br(htmlspecialchars($produk['deskripsi'] ?? 'Tidak ada deskripsi.')) ?></p>
      <p><strong>Stok:</strong> <?= $produk['stok'] > 0 ? $produk['stok'] : '<span class="text-danger">Habis</span>' ?></p>

      <?php if ($produk['stok'] > 0): ?>
        <form method="post" action="checkout.php">
          <input type="hidden" name="id_produk" value="<?= $produk['id'] ?>">
          <input type="hidden" name="harga" value="<?= $produk['harga'] ?>">

          <label class="form-label mt-3"><strong>Pilih Ukuran:</strong></label>
          <?php foreach (['S', 'M', 'L', 'XL'] as $ukuran): ?>
            <div class="form-check size-option d-inline-block me-3">
              <input class="form-check-input" type="radio" name="size" value="<?= $ukuran ?>" id="size<?= $ukuran ?>" required>
              <label class="form-check-label" for="size<?= $ukuran ?>"><?= $ukuran ?></label>
            </div>
          <?php endforeach; ?>

          <div class="mt-4">
            <button type="submit" class="btn btn-success">
              <i class="fas fa-credit-card me-1"></i> Checkout
            </button>
          </div>
        </form>
      <?php else: ?>
        <div class="alert alert-warning mt-3">Produk ini sedang kosong.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="asset/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
