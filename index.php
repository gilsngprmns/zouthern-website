<?php
require "koneksi.php";
session_start();

$produk_result = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zouthern Hemisphere</title>
  <link rel="stylesheet" href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9f9; }
    .bg-custom {
      background-image: url('asset/backgroundhemisphere.jpg');
      background-size: cover;
      background-position: center;
      height: 50vh;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .bg-custom::before {
      content: "";
      position: absolute;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
    }
    .content-wrapper {
      position: relative;
      color: white;
      text-align: center;
      z-index: 1;
    }
    .logo-container img { max-width: 400px; height: auto; }
    .btn-custom { background-color: #ffffff; color: #000000; font-weight: 600; border: none; border-radius: 8px; }
    .btn-custom:hover { background-color: #f1f1f1; }
    footer { background-color: #212529; color: #ffffff; padding: 2rem 0; }
    footer a { color: #ffffff; text-decoration: none; }
    footer a:hover { text-decoration: underline; }
    .card-img-top { object-fit: cover; height: 250px; }
    .navbar-nav .nav-link { color: #fff; }
  </style>
</head>
<body>

<!-- Popup keranjang -->
<div id="cart-popup" style="display:none; position:fixed; top:100px; right:20px; z-index:9999; background:#fff; padding:15px; border:1px solid #ccc; border-radius:10px; max-width:300px;"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <i class="fas fa-compact-disc me-2"></i> Zouthern Hemisphere
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="katalog.php"><i class="fas fa-store me-1"></i>Katalog</a></li>
        
        <!-- Ganti Music dengan Riwayat -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-clock-rotate-left me-1"></i>Riwayat
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="riwayat.php"><i class="fas fa-list me-1"></i>Riwayat Pesanan</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link position-relative" href="#" onclick="showCartPopup()">
            <i class="fas fa-shopping-cart"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?= $_SESSION['cart_count'] ?? 0 ?>
            </span>
          </a>
        </li>

        <?php if (isset($_SESSION['user'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user']['nama']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-circle me-1"></i>Profil</a></li>
              <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus me-1"></i>Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="bg-custom">
  <div class="content-wrapper">
    <div class="logo-container">
      <img src="asset/zouthern hemisphere logo.png" alt="Logo" />
    </div>
  </div>
</div>

<!-- Produk Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">New Stuff</h2>
    <div class="row g-4">
      <?php while ($produk = mysqli_fetch_assoc($produk_result)) : ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <?php
              $img = (!empty($produk['foto']) && file_exists(__DIR__ . '/admin/' . $produk['foto'])) 
                ? 'admin/' . $produk['foto'] 
                : 'admin/upload/default.jpg';
            ?>
            <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($produk['nama']) ?>" />
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($produk['nama']) ?></h5>
              <p class="text-muted"><?= htmlspecialchars($produk['spesifikasi']) ?></p>
              <p class="fw-bold">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
              <a href="detail.php?id=<?= $produk['id'] ?>" class="btn btn-dark mt-auto">
                <i class="fas fa-eye me-2"></i>Lihat / Beli
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <h6>SERVICE</h6>
        <ul class="list-unstyled">
          <li><a href="#">Help & Contact</a></li>
          <li><a href="#">Refund & Returns Policy</a></li>
          <li><a href="#">Delivery</a></li>
          <li><a href="#">Payments</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6>LEGAL</h6>
        <ul class="list-unstyled">
          <li><a href="#">Terms Of Service</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Cookie Policy</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6>TEESTOW</h6>
        <ul class="list-unstyled">
          <li><a href="#">About Us</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">FAQ</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6>GET CONNECTED</h6>
        <a href="https://x.com/zouthernhmsphr" class="text-white me-2"><i class="fab fa-x-twitter"></i></a>
        <a href="https://www.instagram.com/zouthernhemisphere" class="text-white me-2"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com/channel/UCyYigE-_lT3c92W-_leb4TQ" class="text-white me-2"><i class="fab fa-youtube"></i></a>
        <a href="#" class="text-white"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
    <div class="text-center mt-4">
      <small>© 2025 — Powered by TeesStow</small>
    </div>
  </div>
</footer>

<script src="asset/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
<script>
function showCartPopup() {
  fetch('user/get_keranjang.php')
    .then(response => response.text())
    .then(data => {
      const popup = document.getElementById('cart-popup');
      popup.innerHTML = data;
      popup.style.display = 'block';
    });
}

function updateCart(id, change) {
  fetch('user/update_keranjang.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `id_produk=${id}&change=${change}`
  })
  .then(() => showCartPopup());
}
</script>

</body>
</html>
