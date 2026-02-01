<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses penghapusan riwayat pesanan
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $cek = mysqli_query($conn, "
        SELECT p.status, dp.bukti_transfer 
        FROM pesanan p 
        JOIN detail_pesanan dp ON dp.pesanan_id = p.id 
        WHERE p.id = $id_hapus AND p.id_user = $user_id
    ");
    if ($row = mysqli_fetch_assoc($cek)) {
        if (in_array($row['status'], ['selesai', 'dibatalkan'])) {
            if (!empty($row['bukti_transfer']) && file_exists('bukti_transfer/' . $row['bukti_transfer'])) {
                unlink('bukti_transfer/' . $row['bukti_transfer']);
            }
            mysqli_query($conn, "DELETE FROM detail_pesanan WHERE pesanan_id = $id_hapus");
            mysqli_query($conn, "DELETE FROM pesanan WHERE id = $id_hapus");
            header("Location: riwayat.php?hapus_sukses=1");
            exit;
        } else {
            header("Location: riwayat.php?hapus_gagal=1");
            exit;
        }
    }
}

$query = mysqli_query($conn, "
    SELECT 
        p.id AS pesanan_id,
        p.nama AS nama_penerima,
        p.alamat,
        p.metode,
        p.tanggal,
        p.status,
        dp.size,
        dp.harga,
        dp.bukti_transfer,
        pr.nama AS nama_produk,
        pr.foto
    FROM pesanan p
    JOIN detail_pesanan dp ON dp.pesanan_id = p.id
    JOIN produk pr ON pr.id = dp.id_produk
    WHERE p.id_user = $user_id
    ORDER BY p.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link href="asset/bootstrap-5.3.6-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card-order { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .order-header { background-color: #003553; color: white; padding: 15px; border-top-left-radius: 15px; border-top-right-radius: 15px; }
        .order-img { width: 100px; height: auto; border-radius: 8px; cursor: pointer; }
        .bukti-link { text-decoration: none; color: #0d6efd; }
        .btn-order { margin-right: 5px; }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center">Riwayat Pesanan Anda</h2>
    <div class="text-center mb-4">
        <a href="katalog.php" class="btn btn-outline-secondary">&larr; Kembali ke Katalog</a>
    </div>

    <!-- Notifikasi -->
    <?php if (isset($_GET['batal_sukses'])): ?>
        <div class="alert alert-warning text-center">Pesanan berhasil dibatalkan.</div>
    <?php elseif (isset($_GET['batal_gagal'])): ?>
        <div class="alert alert-danger text-center">Pesanan tidak bisa dibatalkan.</div>
    <?php endif; ?>

    <?php if (isset($_GET['hapus_sukses'])): ?>
        <div class="alert alert-success text-center">Riwayat pesanan berhasil dihapus.</div>
    <?php elseif (isset($_GET['hapus_gagal'])): ?>
        <div class="alert alert-danger text-center">Tidak bisa menghapus. Status belum selesai atau dibatalkan.</div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="card card-order">
            <div class="order-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>#<?= $row['pesanan_id'] ?></strong> | <?= date('d M Y H:i', strtotime($row['tanggal'])) ?>
                </div>
                <div>
                    <span class="badge bg-<?= 
                        $row['status'] == 'diproses' ? 'warning' : 
                        ($row['status'] == 'selesai' ? 'success' : 
                        ($row['status'] == 'dibatalkan' ? 'danger' : 'secondary')) ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </div>
            </div>
            <div class="card-body row align-items-center">
                <div class="col-md-2 text-center">
                    <?php
                    $img_path = (!empty($row['foto']) && file_exists(__DIR__ . '/admin/' . $row['foto']))
                        ? 'admin/' . $row['foto']
                        : 'admin/upload/default.jpg';
                    ?>
                    <a href="detail_pesanan.php?id=<?= $row['pesanan_id'] ?>">
                        <img src="<?= $img_path ?>" class="order-img" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                    </a>
                </div>
                <div class="col-md-10">
                    <h5><?= htmlspecialchars($row['nama_produk']) ?> <span class="text-muted">(Ukuran: <?= htmlspecialchars($row['size']) ?>)</span></h5>
                    <p class="mb-1"><strong>Harga:</strong> Rp<?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <p class="mb-1"><strong>Metode:</strong> <?= htmlspecialchars(ucfirst($row['metode'])) ?></p>
                    <p class="mb-1"><strong>Alamat:</strong> <?= htmlspecialchars($row['alamat']) ?></p>
                    <p class="mb-1"><strong>Nama Penerima:</strong> <?= htmlspecialchars($row['nama_penerima']) ?></p>
                    <p class="mb-1">
                        <strong>Bukti Transfer:</strong>
                        <?php if ($row['bukti_transfer']): ?>
                            <a href="bukti_transfer/<?= $row['bukti_transfer'] ?>" class="bukti-link" target="_blank">Lihat Bukti</a>
                        <?php else: ?>
                            <span class="text-muted">Tidak Ada</span>
                        <?php endif; ?>
                    </p>

                    <?php if ($row['status'] == 'dibatalkan'): ?>
                        <p class="mt-2 text-danger"><strong>Pesanan ini telah dibatalkan dan tidak akan diproses lebih lanjut.</strong></p>
                    <?php endif; ?>

                    <!-- Tombol Aksi -->
                    <div class="mt-3">
                        <a href="cetak_struk.php?id=<?= $row['pesanan_id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary btn-order">
                            🧾 Cetak Struk
                        </a>

                        <?php if ($row['status'] == 'diproses'): ?>
                            <a href="batalkan_pesanan.php?id=<?= $row['pesanan_id'] ?>" 
                               class="btn btn-sm btn-outline-danger btn-order"
                               onclick="return confirm('Yakin ingin membatalkan pesanan ini?');">
                               ❌ Batalkan
                            </a>
                        <?php elseif (in_array($row['status'], ['selesai', 'dibatalkan'])): ?>
                            <a href="riwayat.php?hapus=<?= $row['pesanan_id'] ?>" 
                               class="btn btn-sm btn-outline-danger btn-order" 
                               onclick="return confirm('Yakin ingin menghapus riwayat ini?');">
                               🗑 Hapus
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">Belum ada riwayat pesanan.</div>
    <?php endif; ?>
</div>

<script src="asset/bootstrap-5.3.6-dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
</body>
</html>
