<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect ke login jika belum login
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "ID pesanan tidak ditemukan.";
    exit;
}

$id_pesanan = (int) $_GET['id'];

// Cek apakah pesanan milik user dan status masih bisa dibatalkan
$query = mysqli_query($conn, "
    SELECT * FROM pesanan 
    WHERE id = $id_pesanan AND id_user = $user_id
");

if (mysqli_num_rows($query) == 0) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($query);

// Hanya bisa dibatalkan jika status 'pending' atau 'diproses'
if (in_array($data['status'], ['pending', 'diproses'])) {
    // Update status menjadi dibatalkan
    $update = mysqli_query($conn, "
        UPDATE pesanan 
        SET status = 'dibatalkan' 
        WHERE id = $id_pesanan AND id_user = $user_id
    ");

    if ($update) {
        // Redirect kembali ke halaman riwayat
        header("Location: riwayat.php?batal_sukses=1");
        exit;
    } else {
        echo "Gagal membatalkan pesanan.";
    }
} else {
    echo "Pesanan tidak bisa dibatalkan.";
}
?>
