<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Ganggasari</title>
    <style>
        /* 1. Pengaturan Body */
        body { 
            font-family: 'Segoe UI', sans-serif; 
            margin: 0; 
            padding: 40px 20px; 
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* 2. BACKGROUND (Ini yang tadinya menutupi form) */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -2; /* Sangat penting: angka minus agar di paling belakang */
            background-image: url('pemiliktoko.jpg.png'); 
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            transform: scale(1.1);
        }

        /* Overlay Gelap */
        body::after {
            content: "";
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1; /* Di depan foto, tapi di belakang form */
            background: rgba(0, 0, 0, 0.5); 
        }

        /* 3. Konten (Form & Judul) */
        .content-wrapper {
            position: relative;
            z-index: 10; /* Memastikan konten ada di paling depan */
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 { 
            color: white; 
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            margin-bottom: 25px;
            text-align: center;
        }

        .form-box { 
            width: 100%;
            max-width: 450px; 
            padding: 30px; 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.4); 
            box-sizing: border-box;
        }

        label { font-weight: 600; display: block; margin-bottom: 8px; color: #333; }
        input { 
            width: 100%; padding: 12px; margin-bottom: 20px; 
            border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; 
        }

        button { 
            width: 100%; background: #2c3e50; color: white; padding: 15px; 
            border: none; border-radius: 8px; font-weight: bold; cursor: pointer;
            transition: 0.3s;
        }
        button:hover { background: #24313d; }

        .btn-kembali { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }

        /* 4. Slideshow */
        .slideshow-container {
            width: 100%;
            max-width: 700px;
            margin-top: 40px;
            border-radius: 15px;
            overflow: hidden;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .mySlides { display: none; }
        .mySlides img { width: 100%; height: 350px; object-fit: cover; display: block; }
    </style>
</head>
<body>

<div class="content-wrapper">
    <h2>Form Tambah Barang Baru</h2>

    <div class="form-box">
        <form action="proses_tambah.php" method="POST">
            <label>Nama Baju</label>
            <input type="text" name="nama_baju" placeholder="Contoh: Kaos Polos Hitam" required>

            <label>Kategori</label>
            <input type="text" name="kategori" placeholder="Contoh: Atasan" required>

            <label>Harga (Rp)</label>
            <input type="number" name="harga" placeholder="Contoh: 50000" required>

            <label>Jumlah Stok</label>
            <input type="number" name="stok" placeholder="Contoh: 25" required>

            <button type="submit">SIMPAN DATA</button>
            <a href="index.php" class="btn-kembali">← Kembali ke Daftar Barang</a>
        </form>
    </div>

    <div class="slideshow-container">
        <div class="mySlides">
            <img src="pemiliktoko.jpg.png">
        </div>
        <div class="mySlides">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1000">
        </div>
    </div>
</div>

<script>
    let slideIndex = 0;
    showSlides();
    function showSlides() {
        let slides = document.getElementsByClassName("mySlides");
        for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
        slideIndex++;
        if (slideIndex > slides.length) slideIndex = 1;
        if(slides.length > 0) slides[slideIndex-1].style.display = "block";
        setTimeout(showSlides, 3000); 
    }
</script>

</body>
</html>