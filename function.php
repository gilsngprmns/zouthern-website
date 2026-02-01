<?php
if (!function_exists('harus_login')) {
    function harus_login() {
        if (!isset($_SESSION['user'])) {
            // Simpan halaman sebelumnya untuk redirect setelah login
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: login.php");
            exit;
        }
    }
}

if (!function_exists('user_login')) {
    function user_login() {
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }
}

if (!function_exists('bersihkan_input')) {
    function bersihkan_input($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>
