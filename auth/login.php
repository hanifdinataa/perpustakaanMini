<?php
require_once '../config/db.php';
session_start();

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM rifki_users WHERE username='$username'");
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: ../dashboard.php");
            exit;
        } else {
            $pesan = "❌ Password salah.";
        }
    } else {
        $pesan = "❌ Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>Login</h2>
    <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
        <div class="success">✅ Berhasil daftar. Silakan login.</div>
    <?php endif; ?>

    <?php if ($pesan): ?>
        <div class="alert"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
        <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    </form>
</div>
</body>
</html>
        