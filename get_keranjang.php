<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

$html = '';
$total_item = 0;

if (!empty($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $id => $item) {
        $id_int = (int)$id;
        $nama   = htmlspecialchars($item['nama'] ?? 'Produk');
        $jumlah = (int)($item['jumlah'] ?? 0);
        $harga  = (int)($item['harga'] ?? 0);
        $subtotal = $harga * $jumlah;
        $total_item += $jumlah;

        $html .= "
        <div class='cart-item mb-2'>
            <div class='d-flex justify-content-between align-items-center'>
                <div>
                    <strong>{$nama}</strong><br>
                    <small>Rp " . number_format($harga, 0, ',', '.') . "</small><br>
                    <small class='text-muted'>Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "</small>
                </div>
                <div class='d-flex align-items-center'>
                    <button data-id='{$id_int}' class='btn btn-sm btn-outline-secondary kurang-btn'>-</button>
                    <span class='px-2 qty'>{$jumlah}</span>
                    <button data-id='{$id_int}' class='btn btn-sm btn-outline-secondary tambah-btn'>+</button>
                </div>
            </div>
        </div>";
    }
} else {
    $html = "<div class='text-center text-muted'>Keranjang kosong.</div>";
}

echo $html;
