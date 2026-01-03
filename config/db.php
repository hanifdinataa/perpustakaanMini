<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'perpustakaan_mini';

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
