<!DOCTYPE html>
<html>
<head>
    <title>Tentang Kami - Toko Baju Angga</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; overflow-x: hidden; }

        /* KODE UNTUK VIDEO BACKGROUND */
        #video-bg {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1; /* Supaya video ada di belakang konten */
            object-fit: cover; /* Agar video menutupi seluruh layar tanpa gepeng */
        }

        /* Overlay gelap agar teks lebih mudah dibaca */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Hitam transparan 50% */
            z-index: 0;
        }

        nav { background: rgba(51, 51, 51, 0.8); padding: 15px; text-align: center; position: relative; z-index: 10; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 15px; }
        
        .container { 
            position: relative; 
            z-index: 10; 
            width: 80%; 
            margin: 50px auto; 
            background: rgba(255, 255, 255, 0.9); /* Putih sedikit transparan */
            padding: 30px; 
            border-radius: 15px; 
            display: flex; 
            align-items: center; 
            gap: 30px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        
        /* Video Profil (Bukan Background) */
        .video-profil { width: 300px; border-radius: 15px; border: 5px solid #04AA6D; }
        
        .deskripsi { flex: 1; }
        h2 { color: #04AA6D; margin-top: 0; }
        p { line-height: 1.8; color: #333; font-weight: 500; }
        .back-btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #04AA6D; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<video autoplay muted loop id="video-bg">
    <source src="background.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<nav>
    <a href="index.php">HOME</a>
    <a href="tambah.php">TAMBAH STOK</a>
    <a href="tentang.php">TENTANG TOKO</a>
    <a href="kontak.php">KONTAK</a>
</nav>

<div class="container">
    <video class="video-profil" autoplay muted loop>
        <source src="pemilik.mp4" type="video/mp4">
    </video>

    <div class="deskripsi">
        <h2>Profil Pemilik & Toko</h2>
        <p>Halo! Nama saya <b>Angga sukmaa</b>. Video di latar belakang ini menunjukkan suasana toko kami yang selalu aktif memberikan yang terbaik untuk Anda.</p>
        
        <p>Dengan sistem manajemen stok berbasis web ini, kami berkomitmen untuk memberikan pelayanan yang lebih cepat dan terorganisir bagi seluruh pelanggan setia kami.</p>
        
        <p><i>"Kualitas adalah prioritas, kepuasan pelanggan adalah kebahagiaan kami."</i></p>
        
        <a href="index.php" class="back-btn">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>