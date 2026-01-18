<?php
session_start();        // nyalain session
include 'koneksi.php'; // sambung ke database

// ambil input dari form
$username = $_POST['username'];
$password = $_POST['password'];

// cari user di database
$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'"
);

// ambil hasil query
$user = mysqli_fetch_assoc($query);

// kalau user ADA
if ($user) {

    // cek password (HASH vs INPUT)
    if (password_verify($password, $user['password'])) {

        // simpan identitas ke SESSION
        $_SESSION['id']       = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        // arahkan sesuai role
        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }

    } else {
        echo "Password salah";
    }

} else {
    echo "Username tidak ditemukan";
}
