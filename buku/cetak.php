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
    <title>Cetak Daftar Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 8px;
            border: 1px solid #444;
        }

        th {
            background-color: #eee;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .no-print a {
            text-decoration: none;
            background: #007BFF;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<div class="no-print">
    <a href="index.php">← Kembali</a>
    <a href="#" onclick="window.print()">🖨️ Cetak</a>
</div>

<h2>📚 Daftar Buku</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Tahun</th>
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
                  </tr>";
            $no++;
        }
        ?>
    </tbody>
</table>

</body>
</html>
