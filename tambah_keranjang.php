    <?php
    session_start();
    header('Content-Type: application/json');

    // Validasi input
    $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID produk tidak valid']);
        exit;
    }

    // Ambil data produk dari database
    require 'koneksi.php';
    $stmt = $conn->prepare("SELECT id, nama, harga FROM produk WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produk = $result->fetch_assoc();

    if (!$produk) {
        echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan']);
        exit;
    }

    // Tambahkan ke session keranjang
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]['jumlah'] += 1;
    } else {
        $_SESSION['keranjang'][$id] = [
            'nama' => $produk['nama'],
            'harga' => $produk['harga'],
            'jumlah' => 1
        ];
    }

    echo json_encode(['status' => 'success']);
