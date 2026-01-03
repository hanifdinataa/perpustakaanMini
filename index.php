<?php
require_once 'config/db.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>📚 Perpustakaan Mini - Rifki</title>
    <style>
        :root {
            --primary-green: #2d8f47;
            --light-green: #4ade80;
            --accent-blue: #0ea5e9;
            --soft-blue: #e0f2fe;
            --dark-green: #1e5d32;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --gradient-bg: linear-gradient(135deg, #0ea5e9 0%, #2d8f47 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom right, #f0fdfa, #e0f2fe);
            color: var(--text-dark);
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 30px;
            color: var(--primary-green);
        }

        .top-links {
            text-align: right;
            margin-bottom: 20px;
        }

        .top-links a {
            background: var(--gradient-bg);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 30px;
            margin-left: 10px;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .top-links a:hover {
            background: var(--primary-green);
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 12px;
            overflow: hidden;
        }

        thead {
            background: var(--gradient-bg);
            color: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        tbody tr {
            background: #f9f9f9;
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: #e0f2fe;
        }

        tbody td {
            border-bottom: 1px solid #ccc;
        }

        @media (max-width: 768px) {
            .top-links {
                text-align: center;
            }

            .top-links a {
                display: block;
                margin: 10px 0;
            }

            h1 {
                font-size: 1.8rem;
            }

            th, td {
                font-size: 0.9rem;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📚 Daftar Buku Perpustakaan Mini</h1>

    <div class="top-links">
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>
    </div>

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
                      JOIN rifki_kategori ON rifki_buku.kategori_id = rifki_kategori.id";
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
</div>

</body>
</html>
