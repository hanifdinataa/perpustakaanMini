<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Perpustakaan Mini</title>
    <style>
        :root {
            --primary-green: #2d8f47;
            --accent-blue: #0ea5e9;
            --soft-blue: #e0f2fe;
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
            background: linear-gradient(to bottom right, #f0fdfa, #ecfdf5);
            color: var(--text-dark);
            padding: 40px;
        }

        .dashboard {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        h2 {
            font-size: 2rem;
            color: var(--primary-green);
            margin-bottom: 10px;
        }

        p {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px 10px;
            background: var(--gradient-bg);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        a:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .logout {
            background: linear-gradient(135deg, #f43f5e 0%, #b91c1c 100%);
        }

        .logout:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .dashboard {
                padding: 25px;
            }

            h2 {
                font-size: 1.5rem;
            }

            a {
                display: block;
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

<div class="dashboard">
    <h2>👋 Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>Kamu berhasil login ke sistem perpustakaan mini.</p>

    <a href="buku/index.php">📚 Kelola Buku</a>
    <a href="kategori/index.php">📁 Kelola Kategori</a>
    <a href="auth/logout.php" class="logout">🚪 Logout</a>
</div>

</body>
</html>
