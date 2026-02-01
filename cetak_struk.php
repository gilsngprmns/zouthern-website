<?php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID pesanan tidak ditemukan.";
    exit;
}

$id_pesanan = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT 
        p.id, p.nama, p.alamat, p.metode, p.tanggal, p.status,
        dp.size, dp.harga, pr.nama AS nama_produk
    FROM pesanan p
    JOIN detail_pesanan dp ON dp.pesanan_id = p.id
    JOIN produk pr ON pr.id = dp.id_produk
    WHERE p.id = $id_pesanan AND p.id_user = $user_id
");

$data = mysqli_fetch_assoc($query);
if (!$data) {
    echo "Pesanan tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pesanan</title>
    <link href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .struk-box { border: 1px solid #ccc; padding: 20px; max-width: 600px; margin: auto; }
        .text-center { text-align: center; }
        .header { margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="struk-box">
        <div class="header text-center">
            <h4>Zouthern Hemisphere Merch</h4>
            <p><strong>Struk Pesanan</strong></p>
            <hr>
        </div>

        <p><strong>No. Pesanan:</strong> #<?= $data['id'] ?></p>
        <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($data['tanggal'])) ?></p>
        <p><strong>Status:</strong> <?= ucfirst($data['status']) ?></p>
        <hr>

        <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($data['nama']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= ucfirst($data['metode']) ?></p>
        <hr>

        <p><strong>Produk:</strong> <?= htmlspecialchars($data['nama_produk']) ?></p>
        <p><strong>Ukuran:</strong> <?= htmlspecialchars($data['size']) ?></p>
        <p><strong>Harga:</strong> Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>

        <hr>
        <p class="text-center">Terima kasih telah berbelanja!</p>
    </div>
</body>
</html>
