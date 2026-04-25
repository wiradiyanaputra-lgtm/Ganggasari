<?php
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$nama     = $_POST['nama_baju'];
$kategori = $_POST['kategori'];
$harga    = $_POST['harga'];
$stok     = $_POST['stok'];

// Menginput data ke database
$query = "INSERT INTO produk (nama_baju, kategori, harga, stok) VALUES ('$nama', '$kategori', '$harga', '$stok')";

if (mysqli_query($conn, $query)) {
    // Jika berhasil, pindah ke halaman index
    header("location:index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>