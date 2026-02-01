<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user   = $_SESSION['user_id'];
$id_produk = $_POST['id_produk'] ?? null;
$size      = $_POST['size'] ?? null;

if (!$id_produk || !$size) {
    echo "Data produk tidak lengkap.";
    exit;
}

$id_produk = (int)$id_produk;
$size = htmlspecialchars($size);

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id_produk");
$produk = mysqli_fetch_assoc($query);
if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}

$harga = (int)$produk['harga'];
$stok  = (int)$produk['stok'];

if ($stok < 1) {
    echo "<script>alert('Stok produk habis.'); window.location.href='katalog.php';</script>";
    exit;
}

if (isset($_POST['checkout'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $metode   = mysqli_real_escape_string($conn, $_POST['metode']);
    $tanggal  = date('Y-m-d H:i:s');
    $status   = ($metode == 'cod') ? 'diproses' : 'pending';
    $bukti_transfer = '';

    $insert = mysqli_query($conn, "INSERT INTO pesanan (nama, alamat, metode, tanggal, status, id_user)
                                   VALUES ('$nama', '$alamat', '$metode', '$tanggal', '$status', $id_user)");
    if ($insert) {
        $pesanan_id = mysqli_insert_id($conn);

        // Upload bukti jika metode transfer
        if ($metode == 'transfer' && isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
            $dir = "bukti_transfer/";
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $nama_file = uniqid() . '_' . basename($_FILES['bukti']['name']);
            $target = $dir . $nama_file;
            if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target)) {
                $bukti_transfer = $nama_file;
            }
        }

        mysqli_query($conn, "INSERT INTO detail_pesanan (pesanan_id, id_produk, size, harga, bukti_transfer)
                             VALUES ($pesanan_id, $id_produk, '$size', $harga, '$bukti_transfer')");

        if ($metode == 'cod') {
            mysqli_query($conn, "UPDATE produk SET stok = stok - 1 WHERE id = $id_produk");
        }

        echo "<script>alert('Pesanan berhasil dikirim!'); window.location='riwayat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan pesanan.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout Produk - <?= htmlspecialchars($produk['nama']) ?></title>
  <link rel="stylesheet" href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .checkout-wrapper { max-width: 960px; margin: auto; padding: 40px 20px; }
    .checkout-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 30px; }
    .product-info img { width: 100px; border-radius: 10px; }
    .product-info h5 { margin-bottom: 0.5rem; }
    .btn-checkout { background: #ff5e14; border: none; padding: 12px; font-size: 1.1rem; border-radius: 8px; color: #fff; width: 100%; }
    .btn-checkout:hover { background-color: #e8500b; }
    .rekening-box { background: #f0f0f0; padding: 15px; border-radius: 8px; border: 1px solid #ccc; }
  </style>
</head>
<body>

<div class="checkout-wrapper">
  <h2 class="text-center mb-4">Checkout Produk</h2>

  <div class="checkout-card">
    <div class="row mb-4 align-items-center product-info">
      <div class="col-md-3 text-center">
        <img src="admin/<?= htmlspecialchars($produk['foto']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>">
      </div>
      <div class="col-md-9">
        <h5><?= htmlspecialchars($produk['nama']) ?></h5>
        <p class="mb-1">Ukuran: <strong><?= htmlspecialchars($size) ?></strong></p>
        <p class="mb-0">Harga: <strong>Rp <?= number_format($harga, 0, ',', '.') ?></strong></p>
      </div>
    </div>

    <form method="POST" enctype="multipart/form-data" class="form-section">
      <input type="hidden" name="id_produk" value="<?= $id_produk ?>">
      <input type="hidden" name="size" value="<?= htmlspecialchars($size) ?>">

      <div class="mb-3">
        <label>Nama Penerima</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Alamat Lengkap</label>
        <textarea name="alamat" class="form-control" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label>Metode Pembayaran</label>
        <select name="metode" class="form-select" required onchange="toggleBukti(this.value)">
          <option value="">-- Pilih Metode --</option>
          <option value="cod">COD (Bayar di Tempat)</option>
          <option value="transfer">Transfer Bank</option>
        </select>
      </div>

      <div class="mb-3" id="infoRekening" style="display: none;">
        <label>Rekening Transfer</label>
        <div class="rekening-box">
          <strong>Bank BCA</strong><br>
          No. Rekening: <strong>1234567890</strong><br>
          A.N: <strong>Zouthern Hemisphere</strong>
        </div>
      </div>

      <div class="mb-3" id="uploadBukti" style="display: none;">
        <label>Upload Bukti Transfer</label>
        <input type="file" name="bukti" class="form-control">
      </div>

      <button type="submit" name="checkout" class="btn-checkout mt-3">Kirim Pesanan</button>
    </form>
  </div>
</div>

<script>
function toggleBukti(value) {
  const show = value === 'transfer';
  document.getElementById('uploadBukti').style.display = show ? 'block' : 'none';
  document.getElementById('infoRekening').style.display = show ? 'block' : 'none';
}
</script>

</body>
</html>
