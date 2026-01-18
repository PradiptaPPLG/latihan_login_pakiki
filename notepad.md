1. How connect to db & table?
2. How the logic of the form?

jawaban:
1. menggunakan syntax $conn = mysqli_connect("localhost","root","","ecommerce_db"); set sebagai connection untuk php
2. Form login (HTML) -> $_POST -> SELECT ke database -> password_verify -> SESSION -> Redirect

-----------------------------------------------------------------------------------------
catatan:
1. BUAT DATABASE & TABEL
- Masuk phpMyAdmin → SQL

CREATE DATABASE ecommerce_db;
USE ecommerce_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('admin','user'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

kenapa password berupa varchar?? karena hash itu panjang, terdiri dari gabungan simbol, huruf dan angka, ngga cuma "123" doangg

2. buat koneksi.php (jembatan buat ke database nya) isinya kayak identitas db kalian
koneksi.php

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

- PENTING: semua file harus memuat data ini, pakai include koneksi.php

3. buat register.php (untuk menyimpan data dan juga hash)
register.php

<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];

    // HASH password (INI PENTING)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = 'user';

    $query = "INSERT INTO users (username, email, password, role)
              VALUES ('$username','$email','$password','$role')";

    mysqli_query($conn, $query);

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Register User</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="register">Daftar</button>
</form>

</body>
</html>

- jadi alurnya: Form → POST → password_hash → INSERT → login.php

4. login.php (login tampilannya doang)
login.php

<!DOCTYPE html>
<html>
<body>

<h2>Login E-Commerce</h2>

<form method="POST" action="login_process.php">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button>Login</button>
</form>

<p>Belum punya akun? <a href="register.php">Register</a></p>

</body>
</html>

- Login BELUM ngecek apa-apa

5. login_process.php (diibaratkan inti/otaknya)
login_process.php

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


cara kerjanya: kalo si user ada DAN password cocok → login sukses

6. buat admin dashboard
admin_dashboard.php

<?php
session_start();

// proteksi halaman
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
}
?>

<h1>Admin Dashboard</h1>
<p>Halo <?= $_SESSION['username']; ?></p>

<a href="logout.php">Logout</a>

7. buat juga untuk usernya (user dashboard)
user_dashboard.php

<?php
session_start();

if ($_SESSION['role'] != 'user') {
    header("Location: login.php");
}
?>

<h1>User Dashboard</h1>
<p>Halo <?= $_SESSION['username']; ?></p>

<a href="logout.php">Logout</a>

8. buat logout nya
logout.php

<?php
session_start();
session_destroy();
header("Location: login.php");

- logout = hapus SESSION/ menghentikan sesi

-------------------------------------------------------
ANALISIS BUG DAN KESALAHAN
1. username dan password sudah tepat (admin) tapi tetap tidak bisa ditemukan
jawaban: itu karena hash nya berbeda (setiap hash akan berubah ketika di refresh, dan setiap hash terbaru wajib ditambahkan ke database)
UPDATE users
SET password = '$2y$10$h2DOFUTHqdrJmcGyArbNUO5HKhu.bSUVJFiW4R6XjBtoZ6QiwZHmy',
    role = 'admin'
WHERE username = 'admin';

gunakan hash.php untuk mengecek hash dan HASH AKAN BERUBAH KETIKA DI REFRESH, harus 1x cek
hash untuk 123=$2y$10$h2DOFUTHqdrJmcGyArbNUO5HKhu.bSUVJFiW4R6XjBtoZ6QiwZHmy
