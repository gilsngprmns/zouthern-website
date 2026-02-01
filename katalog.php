<?php
session_start();
require "koneksi.php";

// Validasi sorting
$valid_sorts = [
    'latest' => 'id DESC',
    'low'    => 'harga ASC',
    'high'   => 'harga DESC',
];
$sort_key = $_GET['sort'] ?? '';
$order_by = $valid_sorts[$sort_key] ?? 'id DESC';

// Ambil data produk
$stmt = $conn->prepare("SELECT id, nama, harga, foto FROM produk ORDER BY {$order_by}");
$stmt->execute();
$produk_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Zouthern Hemisphere Merch</title>
  <link rel="stylesheet" href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body { background-color: #fdfdfd; font-family: 'Segoe UI', sans-serif; }
    .card-img-top { height: 280px; object-fit: cover; border-radius: .75rem .75rem 0 0; transition: .3s; }
    .card-img-top:hover { opacity: .85; }
    .card { border: none; border-radius: .75rem; }
    .heart-icon { position: absolute; top: .75rem; right: .75rem; color: #dc3545; font-size: 1.1rem; }
    .product-name { font-weight: 500; font-size: 1rem; }
    .price-text { color: #3a3a3a; font-weight: 500; font-size: .95rem; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <i class="fas fa-compact-disc me-2"></i>Zouthern Hemisphere
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="katalog.php"><i class="fas fa-store me-1"></i>Katalog</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="fas fa-music me-1"></i>Music
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="#">Spotify</a></li>
            <li><a class="dropdown-item" href="#">Bandcamp</a></li>
            <li><a class="dropdown-item" href="#">YouTube</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="riwayat.php">
            <i class="fas fa-clock-rotate-left me-1"></i>Riwayat
          </a>
        </li>
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user']['nama']) ?></a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus me-1"></i>Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten utama -->
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-0">Zouthern Hemisphere Merch</h2>
      <small class="text-muted">Official Store</small>
    </div>
    <form method="get" class="d-flex">
      <select name="sort" class="form-select" onchange="this.form.submit()">
        <option value="" <?= $sort_key === '' ? 'selected' : '' ?>>Default Sorting</option>
        <option value="latest" <?= $sort_key === 'latest' ? 'selected' : '' ?>>Newest</option>
        <option value="low" <?= $sort_key === 'low' ? 'selected' : '' ?>>Price: Low to High</option>
        <option value="high" <?= $sort_key === 'high' ? 'selected' : '' ?>>Price: High to Low</option>
      </select>
    </form>
  </div>

  <div class="product-grid">
    <?php while ($p = $produk_result->fetch_assoc()): 
      $imgPath = __DIR__ . '/admin/' . $p['foto'];
      $imgUrl  = (file_exists($imgPath) && !empty($p['foto']))
                 ? 'admin/' . htmlspecialchars($p['foto'])
                 : 'admin/upload/default.jpg';
    ?>
    <div class="position-relative">
      <div class="card shadow-sm">
        <a href="detail.php?id=<?= (int)$p['id'] ?>">
          <img src="<?= $imgUrl ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nama']) ?>">
        </a>
        <i class="fas fa-heart heart-icon"></i>
        <div class="card-body text-center">
          <div class="product-name"><?= htmlspecialchars($p['nama']) ?></div>
          <div class="price-text">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
          <a href="detail.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-dark mt-2">
            <i class="fas fa-eye me-1"></i>Lihat Detail
          </a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<script src="asset/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
