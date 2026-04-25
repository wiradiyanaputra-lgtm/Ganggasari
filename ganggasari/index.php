<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Toko Baju - Ganggasari</title>
    <style>
        /* 1. Teknik Background Blur */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 0; color: #333; min-height: 100vh; 
            position: relative; overflow-x: hidden;
        }

        body::before {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -2;
            background-image: url('baju.jpg.jpeg'); background-size: cover;
            background-position: center; filter: blur(10px); transform: scale(1.1);
        }

        body::after {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1; background: rgba(0, 0, 0, 0.4); 
        }

        /* 2. Navigasi */
        nav { 
            background: #2c3e50; padding: 15px 40px; display: flex; gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        nav a { 
            color: #ecf0f1; text-decoration: none; font-weight: 600; 
            font-size: 14px; transition: 0.3s; text-transform: uppercase;
        }
        nav a:hover { color: #1abc9c; }

        /* 3. Konten Utama */
        .container { padding: 40px; max-width: 1100px; margin: 0 auto; }

        h2 { 
            color: white; border-left: 5px solid #1abc9c; padding-left: 15px; 
            margin-bottom: 25px; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        /* 4. Tabel */
        table { 
            border-collapse: collapse; width: 100%; background: rgba(255, 255, 255, 0.95); 
            border-radius: 10px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            margin-bottom: 40px;
        }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #2c3e50; color: white; text-transform: uppercase; }
        tr:hover { background-color: #f1fdf9; }

        /* 5. Tombol Order Custom */
        .btn-order {
            background: #1abc9c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-order:hover {
            background: #16a085;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transform: scale(1.05);
        }

        /* 6. Slideshow */
        .slideshow-container {
            width: 100%; position: relative; border-radius: 15px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 5px solid white;
        }
        .mySlides { display: none; }
        .mySlides img { width: 100%; height: 450px; object-fit: cover; }
        .fade { animation: fadeAnim 1.5s ease-in-out; }
        @keyframes fadeAnim {
            from { opacity: 0.7; } to { opacity: 1; }
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php">HOME</a>
    <a href="tambah.php">TAMBAH STOK</a>
    <a href="tanya-ai.php">TANYA AI</a>
    <a href="tentang.php">TENTANG TOKO</a>
    <a href="kontak.php">KONTAK</a>
</nav>

<div class="container">
    <h2>Daftar Persediaan Barang</h2>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Baju</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th> </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Gunakan $conn sesuai dengan variabel di koneksi.php kamu
            $query = mysqli_query($conn, "SELECT * FROM produk");
            while($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama_baju']."</td>
                        <td>".$row['kategori']."</td>
                        <td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>
                        <td>".$row['stok']." unit</td>
                        <td>
                            <a href='order.php?id=".$row['id']."' class='btn-order'>ORDER</a>
                        </td>
                      </tr>";
            } 
            ?>
        </tbody>
    </table>

    <div class="slideshow-container">
        <div class="mySlides fade"><img src="baju.jpg.jpeg"></div>
        <div class="mySlides fade"><img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1200"></div>
        <div class="mySlides fade"><img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=1200"></div>
    </div>
</div>

<script>
    let slideIndex = 0;
    showSlides();
    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        for (i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}    
        if(slides.length > 0) { slides[slideIndex-1].style.display = "block"; }
        setTimeout(showSlides, 3000); 
    }
</script>

</body>
</html>