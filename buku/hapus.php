<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/db.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM rifki_buku WHERE id = $id");

header('Location: index.php');
exit;
