<?php
session_start();

if ($_SESSION['role'] != 'user') {
    header("Location: login.php");
}
?>

<h1>User Dashboard</h1>
<p>Halo <?= $_SESSION['username']; ?></p>

<a href="logout.php">Logout</a>
