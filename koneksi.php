<?php

$conn = mysqli_connect("localhost","root","","toko");

if (!$conn) {
  echo "koneksi gagal" . mysqli_connect_errno();
  exit();
}




?>
