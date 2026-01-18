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
