<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_pesanan = (int) ($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Ambil data pesanan
$query = mysqli_query($conn, "
    SELECT 
        p.*, 
        dp.id AS detail_id, dp.size, dp.harga, dp.bukti_transfer,
        pr.nama AS nama_produk, pr.foto
    FROM pesanan p
    JOIN detail_pesanan dp ON p.id = dp.pesanan_id
    JOIN produk pr ON pr.id = dp.id_produk
    WHERE p.id = $id_pesanan AND p.id_user = $user_id
");

$data = mysqli_fetch_assoc($query);
if (!$data) {
    echo "<div style='padding:20px;'>Pesanan tidak ditemukan.</div>";
    exit;
}

// Batalkan pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batal'])) {
    if ($data['status'] === 'diproses') {
        mysqli_query($conn, "UPDATE pesanan SET status = 'dibatalkan' WHERE id = $id_pesanan AND id_user = $user_id");
        header("Location: detail_pesanan.php?id=$id_pesanan&batal=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <link href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .order-img {
            width: 150px;
            border-radius: 10px;
        }
        .badge-status {
            font-size: 1rem;
            text-transform: capitalize;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4 text-center">Detail Pesanan #<?= $data['id'] ?></h2>
    
    <?php if (isset($_GET['batal'])): ?>
        <div class="alert alert-success">Pesanan berhasil dibatalkan.</div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>Status:</strong>
            <span class="badge badge-status bg-<?= 
                $data['status'] == 'diproses' ? 'warning' : 
                ($data['status'] == 'selesai' ? 'success' : 
                ($data['status'] == 'dibatalkan' ? 'danger' : 'secondary')) ?>">
                <?= htmlspecialchars($data['status']) ?>
            </span>
        </div>
        <div class="card-body row">
            <div class="col-md-4 text-center">
                <?php
                    $img = (!empty($data['foto']) && file_exists(__DIR__ . '/admin/' . $data['foto'])) 
                        ? 'admin/' . $data['foto']
                        : 'admin/upload/default.jpg';
                ?>
                <img src="<?= $img ?>" class="order-img mb-3" alt="<?= htmlspecialchars($data['nama_produk']) ?>">
                <p><strong><?= htmlspecialchars($data['nama_produk']) ?></strong></p>
                <p>Ukuran: <?= htmlspecialchars($data['size']) ?></p>
                <p>Harga: Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>
            </div>
            <div class="col-md-8">
                <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($data['nama']) ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
                <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars(ucfirst($data['metode'])) ?></p>
                <p><strong>Tanggal Pesan:</strong> <?= date('d M Y H:i', strtotime($data['tanggal'])) ?></p>
                <p><strong>Bukti Transfer:</strong> 
                    <?php if ($data['bukti_transfer']): ?>
                        <a href="bukti_transfer/<?= $data['bukti_transfer'] ?>" target="_blank">Lihat Bukti</a>
                    <?php else: ?>
                        <span class="text-muted">Tidak tersedia</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="riwayat.php" class="btn btn-secondary">← Kembali</a>

        <div>
            <?php if ($data['status'] === 'diproses'): ?>
                <form method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    <button type="submit" name="batal" class="btn btn-danger">Batalkan Pesanan</button>
                </form>
            <?php endif; ?>
            <a href="cetak_struk.php?id=<?= $data['id'] ?>" class="btn btn-primary ms-2" target="_blank">
                Cetak Struk
            </a>
        </div>
    </div>
</div>

<script src="asset/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
