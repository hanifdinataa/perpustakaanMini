<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'];

// Hapus hanya jika belum dipakai di buku
mysqli_query($conn, "DELETE FROM rifki_kategori WHERE id=$id");

header("Location: index.php");
exit;
