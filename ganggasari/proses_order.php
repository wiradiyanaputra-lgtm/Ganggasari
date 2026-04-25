<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $barang = $_POST['barang']; // Berisi nama_baju
    $jumlah = $_POST['jumlah'];
    $alamat = $_POST['alamat'];

    // 1. CEK STOK TERLEBIH DAHULU
    $cek_stok = mysqli_query($conn, "SELECT stok FROM produk WHERE nama_baju = '$barang'");
    $data = mysqli_fetch_assoc($cek_stok);
    $stok_sekarang = $data['stok'];

    if ($jumlah > $stok_sekarang) {
        // JIKA STOK TIDAK CUKUP
        echo "<script>
                alert('Mohon maaf, stok tidak cukup! Stok tersedia saat ini: $stok_sekarang unit.');
                window.location.href='order.php';
              </script>";
    } else {
        // JIKA STOK CUKUP, LANJUT UPDATE
        $update = mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE nama_baju = '$barang'");

        if ($update) {
            // SETTING NOMOR WA (Ganti 628... dengan nomor kamu)
            $no_wa = "6285238789658"; 

            // TEMPLATE PESAN
            $pesan = "*PESANAN BARU - GANGGASARI*%0A";
            $pesan .= "-----------------------------------%0A";
            $pesan .= "*Nama:* " . $nama . "%0A";
            $pesan .= "*Barang:* " . $barang . "%0A";
            $pesan .= "*Jumlah:* " . $jumlah . " pcs%0A";
            $pesan .= "*Alamat:* " . $alamat . "%0A";
            $pesan .= "-----------------------------------%0A";
            $pesan .= "Stok di sistem sudah otomatis berkurang.";

            header("Location: https://api.whatsapp.com/send?phone=$no_wa&text=$pesan");
        } else {
            echo "Gagal mengupdate stok: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: index.php");
}
?>