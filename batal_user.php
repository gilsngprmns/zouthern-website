<?php
require 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesanan_id = intval($_POST['pesanan_id']);

    // Cek apakah pesanan milik user yang login (opsional untuk keamanan)
    $cek = mysqli_query($conn, "SELECT id_user FROM pesanan WHERE id = $pesanan_id");
    $data = mysqli_fetch_assoc($cek);

    if ($data['id_user'] == $_SESSION['id_user']) {
        // Hapus detail pesanan dahulu
        mysqli_query($conn, "DELETE FROM detail_pesanan WHERE pesanan_id = $pesanan_id");
        // Hapus pesanan utama
        mysqli_query($conn, "DELETE FROM pesanan WHERE id = $pesanan_id");

        // Redirect balik ke riwayat dengan notifikasi
        header("Location: riwayat.php?batal=1");
        exit;
    } else {
        // Jika user tidak sesuai, tolak
        header("Location: riwayat.php?batal=0");
        exit;
    }
}
?>
