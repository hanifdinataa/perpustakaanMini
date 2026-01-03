<?php
require_once '../config/db.php';
session_start();

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM rifki_users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "❌ Username sudah digunakan.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO rifki_users (username, password) VALUES ('$username', '$hash')");
        if ($insert) {
            header("Location: login.php?register=success");
            exit;
        } else {
            $pesan = "❌ Gagal mendaftar.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>Daftar Akun</h2>
    <?php if ($pesan): ?>
        <div class="alert"><?= $pesan ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
</div>
</body>
</html>
