<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_kategori']);
    if ($nama != '') {
        mysqli_query($conn, "INSERT INTO rifki_kategori (nama_kategori) VALUES ('$nama')");
        header("Location: index.php");
        exit;
    } else {
        $error = "Kategori tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>➕ Tambah Kategori</h2>
    <?php if (isset($error)) echo "<div class='alert'>$error</div>"; ?>
    <form method="POST">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit">Simpan</button>
        <a href="index.php">← Kembali</a>
    </form>
</div>
</body>
</html>
