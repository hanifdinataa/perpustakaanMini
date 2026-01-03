<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

$id = $_GET['id'];
$buku = mysqli_query($conn, "SELECT * FROM rifki_buku WHERE id = $id");
$data = mysqli_fetch_assoc($buku);

if (!$data) {
    die("Data tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $kategori_id = $_POST['kategori_id'];

    $query = "UPDATE rifki_buku SET 
              judul='$judul', penulis='$penulis', tahun='$tahun', kategori_id='$kategori_id' 
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal mengedit buku.";
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM rifki_kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        <?php include '../templates/form-style.css'; ?>
    </style>
</head>
<body>
<div class="form-container">
    <h2>✏️ Edit Buku</h2>

    <?php if (isset($error)) echo "<div class='alert'>$error</div>"; ?>

    <form method="POST">
        <label>Judul Buku:</label>
        <input type="text" name="judul" value="<?= $data['judul'] ?>" required>

        <label>Penulis:</label>
        <input type="text" name="penulis" value="<?= $data['penulis'] ?>" required>

        <label>Tahun Terbit:</label>
        <input type="number" name="tahun" value="<?= $data['tahun'] ?>" required>

        <label>Kategori:</label>
        <select name="kategori_id" required>
            <?php while ($row = mysqli_fetch_assoc($kategori)) : ?>
                <option value="<?= $row['id'] ?>" <?= $row['id'] == $data['kategori_id'] ? 'selected' : '' ?>>
                    <?= $row['nama_kategori'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">← Kembali</a>
    </form>
</div>
</body>
</html>
