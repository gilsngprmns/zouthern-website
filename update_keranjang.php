<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan']);
    exit;
}

$id   = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
$aksi = filter_input(INPUT_POST, 'aksi', FILTER_SANITIZE_STRING);

if ($id === null || $id === false) {
    echo json_encode(['status' => 'error', 'message' => 'ID produk tidak valid']);
    exit;
}

if (empty($_SESSION['keranjang']) || !isset($_SESSION['keranjang'][$id])) {
    echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan di keranjang']);
    exit;
}

switch ($aksi) {
    case 'tambah':
        $_SESSION['keranjang'][$id]['jumlah']++;
        break;

    case 'kurang':
        $_SESSION['keranjang'][$id]['jumlah']--;
        if ($_SESSION['keranjang'][$id]['jumlah'] <= 0) {
            unset($_SESSION['keranjang'][$id]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid']);
        exit;
}

$cart_count = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $cart_count += (int)$item['jumlah'];
}

echo json_encode([
    'status'     => 'success',
    'cart_count' => $cart_count
]);
