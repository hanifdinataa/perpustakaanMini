<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';
$kategori = mysqli_query($conn, "SELECT * FROM rifki_kategori ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <style>
        body { font-family: Arial; background: #eef2f3; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .top { text-align: right; margin-bottom: 10px; }
        .top a { text-decoration: none; padding: 6px 12px; background: #007BFF; color: white; border-radius: 4px; margin-left: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: left; }
        th { background: #333; color: white; }
        .btn { text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <h2>📁 Data Kategori Buku</h2>

    <div class="top">
        <a href="tambah.php">➕ Tambah</a>
        <a href="../dashboard.php">🏠 Dashboard</a>
    </div>

    <table>
        <tr>
            <th>#</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($kategori)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                <td>
                    <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn delete" href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
