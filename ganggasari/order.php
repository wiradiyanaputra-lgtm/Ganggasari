<?php 
include 'koneksi.php'; 

// 1. Ambil ID dari URL (untuk otomatis pilih barang dari index)
$id_pilihan = isset($_GET['id']) ? $_GET['id'] : '';

// 2. Ambil semua data produk dari tabel produk
// Pastikan variabel koneksimu adalah $conn (sesuai index.php)
$query_produk = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Barang - Ganggasari</title>
    <style>
        /* Reset & Base */
        * { box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 0; min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
        }

        /* Background Blur (Konsisten dengan index.php) */
        body::before {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -2;
            background-image: url('baju.jpg.jpeg'); background-size: cover;
            background-position: center; filter: blur(10px); transform: scale(1.1);
        }
        body::after {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1; background: rgba(0, 0, 0, 0.6); 
        }

        /* Container Form */
        .form-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            color: white;
            margin: 20px auto;
        }

        h2 { 
            border-left: 5px solid #1abc9c; 
            padding-left: 15px; 
            margin-top: 0;
            margin-bottom: 25px;
        }

        label { 
            display: block; 
            margin: 15px 0 5px; 
            font-weight: 600; 
            font-size: 14px; 
        }

        /* Input, Select, Textarea */
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.95);
            font-size: 14px;
            color: #333;
            display: block; /* Memastikan elemen muncul */
        }

        textarea {
            resize: vertical;
            min-height: 80px; /* Memberi tinggi minimal pada kotak alamat */
            font-family: inherit;
        }

        /* Tombol Kirim */
        button {
            background: #1abc9c;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            margin-top: 25px;
        }

        button:hover {
            background: #16a085;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 188, 156, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #1abc9c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Form Order Barang</h2>

    <form action="proses_order.php" method="POST">
        <label>Nama Anda:</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

        <label>Pilih Produk:</label>
        <select name="barang" required>
            <option value="">-- Pilih Baju --</option>
            <?php while($row = mysqli_fetch_array($query_produk)) { ?>
                <option value="<?php echo $row['nama_baju']; ?>" <?php echo ($id_pilihan == $row['id']) ? 'selected' : ''; ?>>
                    <?php echo $row['nama_baju']; ?> (Stok: <?php echo $row['stok']; ?>)
                </option>
            <?php } ?>
        </select>

        <label>Jumlah Pesanan:</label>
        <input type="number" name="jumlah" min="1" placeholder="Beli berapa pcs?" required>

        <label>Alamat Lengkap:</label>
        <textarea name="alamat" placeholder="Tulis alamat pengiriman lengkap..." required></textarea>

        <button type="submit" name="submit">Konfirmasi & Kirim WA</button>
    </form>

    <a href="index.php" class="back-link">← Kembali ke Katalog</a>
</div>

</body>
</html>