<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "toko_baju"; // Hapus '_db' agar sesuai dengan nama di Laragon/HeidiSQL

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>