<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rifki_kategori WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_kategori']);
    if ($nama != '') {
        mysqli_query($conn, "UPDATE rifki_kategori SET nama_kategori='$nama' WHERE id=$id");
        header("Location: index.php");
        exit;
    } else {
        $error = "Nama kategori tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>✏️ Edit Kategori</h2>
    <?php if (isset($error)) echo "<div class='alert'>$error</div>"; ?>
    <form method="POST">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>
        <button type="submit">Simpan</button>
        <a href="index.php">← Kembali</a>
    </form>
</div>
</body>
</html>
