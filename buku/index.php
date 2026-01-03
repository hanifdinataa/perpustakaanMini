<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-bar {
            text-align: right;
            margin-bottom: 15px;
        }

        .top-bar a {
            text-decoration: none;
            padding: 8px 15px;
            margin-left: 5px;
            background-color: #007BFF;
            color: white;
            border-radius: 4px;
        }

        .top-bar a.logout {
            background-color: #dc3545;
        }

        .top-bar a:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a.action-btn {
            margin-right: 5px;
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        a.action-btn.delete {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Data Buku</h2>

    <div class="top-bar">
        <a href="cetak.php" target="_blank">🖨️ Cetak</a>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="tambah.php">➕ Tambah Buku</a>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT rifki_buku.*, rifki_kategori.nama_kategori 
                  FROM rifki_buku 
                  JOIN rifki_kategori ON rifki_buku.kategori_id = rifki_kategori.id 
                  ORDER BY rifki_buku.id DESC";

        $result = mysqli_query($conn, $query);
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['judul']}</td>
                    <td>{$row['penulis']}</td>
                    <td>{$row['nama_kategori']}</td>
                    <td>{$row['tahun']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}' class='action-btn'>Edit</a>
                        <a href='hapus.php?id={$row['id']}' class='action-btn delete' onclick='return confirm(\"Yakin ingin menghapus buku ini?\");'>Hapus</a>
                    </td>
                  </tr>";
            $no++;
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
