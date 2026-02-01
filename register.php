<?php
require 'koneksi.php';
session_start();

if (isset($_POST['registerbtn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    $cek = mysqli_query($conn, "SELECT * FROM pengguna WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location.href='register.php';</script>";
        exit;
    }

    $simpan = mysqli_query($conn, "INSERT INTO pengguna (nama, username, password) VALUES ('$nama', '$username', '$password')");
    if ($simpan) {
        echo "<script>alert('Registrasi berhasil, silakan login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Registrasi gagal.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Zouthern Hemisphere</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #0d0d0d; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background-color: #1c1c1e; padding: 40px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.3); text-align: center; }
    .login-box h2 { font-size: 24px; margin-bottom: 10px; }
    .login-box p { color: #aaa; font-size: 14px; margin-bottom: 25px; }
    .form-group { position: relative; margin-bottom: 20px; text-align: left; }
    .form-group i { position: absolute; top: 50%; left: 12px; transform: translateY(-50%); color: #888; }
    .form-control { width: 100%; padding: 12px 12px 12px 40px; background-color: #2c2c2e; border: none; border-radius: 8px; color: #fff; font-size: 14px; }
    .form-control::placeholder { color: #aaa; }
    .btn-primary { width: 100%; background-color: #1574b7; border: none; padding: 12px; border-radius: 8px; color: #fff; font-weight: 600; font-size: 15px; cursor: pointer; margin-top: 10px; }
    .btn-primary:hover { background-color: #125d95; }
    a { color: #4a90e2; text-decoration: none; font-size: 14px; display: inline-block; margin-top: 15px; }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="login-box">
    <img src="asset/zouthern hemisphere logo.png" alt="Logo" style="width: 200px; margin-bottom: 20px;">
    <h2>Registrasi</h2>
    <p>Silakan buat akun untuk melanjutkan</p>

    <form action="" method="POST">
      <div class="form-group">
        <i class="fas fa-user"></i>
        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required />
      </div>
      <div class="form-group">
        <i class="fas fa-envelope"></i>
        <input type="text" name="username" class="form-control" placeholder="Username" required />
      </div>
      <div class="form-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" class="form-control" placeholder="Password" required />
      </div>
      <button type="submit" class="btn-primary" name="registerbtn">Register</button>
    </form>

    <a href="login.php">Sudah punya akun? Login</a>
  </div>
</body>
</html>
