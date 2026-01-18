<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecommerce_db";

// bikin koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal!");
}
?>
