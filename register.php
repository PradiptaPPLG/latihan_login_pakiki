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
