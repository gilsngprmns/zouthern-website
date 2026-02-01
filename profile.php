<?php
require "koneksi.php";
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil - Zouthern Hemisphere</title>
</head>
<body>
  <h2>Selamat datang, <?= htmlspecialchars($user['nama']) ?></h2>
  <p>Username: <?= htmlspecialchars($user['username']) ?></p>
  <a href="logout.php">Logout</a>
</body>
</html>
