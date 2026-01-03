<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $kategori_id = $_POST['kategori_id'];

    $query = "INSERT INTO rifki_buku (judul, penulis, tahun, kategori_id)
              VALUES ('$judul', '$penulis', '$tahun', '$kategori_id')";

    if (mysqli_query($conn, $query)) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal menambahkan buku.";
    }
}

// Ambil data kategori
$kategori = mysqli_query($conn, "SELECT * FROM rifki_kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>➕ Tambah Buku</h2>

    <?php if (isset($error)) echo "<div class='alert'>$error</div>"; ?>

    <form method="POST">
        <label>Judul Buku:</label>
        <input type="text" name="judul" required>

        <label>Penulis:</label>
        <input type="text" name="penulis" required>

        <label>Tahun Terbit:</label>
        <input type="number" name="tahun" required>

        <label>Kategori:</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($row = mysqli_fetch_assoc($kategori)) : ?>
                <option value="<?= $row['id'] ?>"><?= $row['nama_kategori'] ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Simpan</button>
        <a href="index.php">← Kembali</a>
    </form>
</div>
</body>
</html>
