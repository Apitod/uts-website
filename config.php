<?php
// Konfigurasi Database

$host    = 'localhost';
$dbname  = 'hotel_claro';
$db_user = 'root';
$db_pass = '';

$conn = mysqli_connect($host, $db_user, $db_pass, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

session_start();
?>
