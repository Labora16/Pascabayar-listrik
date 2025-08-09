<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // GANTI 'user' MENJADI 'pengguna'
    $result = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username' AND password='$password'");
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['level'] = $row['level'];
        $_SESSION['id_user'] = $row['id_pengguna']; // disesuaikan dengan nama kolom dari database

        // Redirect berdasarkan level
        if ($row['level'] == 'admin') {
            header("Location: pages/dashboard.php");
        } else {
            header("Location: pages/pelanggan_dashboard.php");
        }
    } else {
        echo "<script>alert('Login gagal! Username atau password salah');</script>";
    }
}
?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
    <form class="idx" method="POST">
        <h2>Login</h2>
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>
