<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Ganggasari</title>
    <style>
        /* 1. Background Blur Konsisten */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 40px 20px; 
            display: flex; flex-direction: column; align-items: center;
            min-height: 100vh; position: relative; overflow-x: hidden;
        }

        /* Foto background blur */
        body::before {
            content: ""; position: fixed; inset: 0; z-index: -2;
            background-image: url('pemiliktoko.jpg.png'); 
            background-size: cover; background-position: center;
            filter: blur(10px); transform: scale(1.1);
        }

        /* Overlay Gelap */
        body::after {
            content: ""; position: fixed; inset: 0; z-index: -1;
            background: rgba(0, 0, 0, 0.5); 
        }

        /* 2. Judul */
        h2 { 
            color: white; text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            margin-bottom: 30px; text-align: center;
            position: relative; z-index: 10;
        }

        /* 3. Card Kontak */
        .contact-card {
            width: 100%; max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px; border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            text-align: center;
            /* KUNCI AGAR BISA DIKLIK: Z-index harus positif */
            position: relative; 
            z-index: 10; 
        }

        .contact-card p { color: #555; margin-bottom: 25px; }

        /* 4. List Media Sosial */
        .social-list { list-style: none; padding: 0; margin: 0; }

        .social-item {
            display: flex; align-items: center;
            background: #f8f9fa; margin-bottom: 12px;
            padding: 12px 20px; border-radius: 12px;
            text-decoration: none; color: #2c3e50;
            font-weight: 600; transition: 0.3s;
            border: 1px solid #eee;
            /* Memastikan area klik aktif */
            cursor: pointer;
            pointer-events: auto;
        }

        .social-item:hover {
            background: #fff; transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-color: #1abc9c; color: #1abc9c;
        }

        .social-item img {
            width: 30px; height: 30px; margin-right: 15px;
        }

        .btn-home {
            display: inline-block; margin-top: 25px;
            color: #7f8c8d; text-decoration: none; font-size: 14px;
        }
        .btn-home:hover { color: #1abc9c; text-decoration: underline; }
    </style>
</head>
<body>

    <h2>Hubungi Admin Ganggasari</h2>

    <div class="contact-card">
        <p>Jika ada kendala sistem atau ingin bertanya, silakan hubungi kami melalui media sosial di bawah ini:</p>

        <div class="social-list">
            <a href="https://wa.me/6285238789658" class="social-item" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/3670/3670051.png" alt="WhatsApp">
                085238789658
            </a>

            <a href="https://instagram.com/anggawiradiyana" class="social-item" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/3955/3955024.png" alt="Instagram">
                @anggawiradiyana
            </a>

            <a href="https://www.facebook.com/share/1Fcu9B8zQN/" class="social-item" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/5968/5968764.png" alt="Facebook">
                Dek Angga
            </a>

            <a href="https://www.tiktok.com/@don_biyu" class="social-item" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png" alt="TikTok">
                @don_biyu
            </a>

            <a href="mailto:wiradiyanaputra@gmail.com" class="social-item">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Email">
                <span>wiradiyanaputra@gmail.com</span>
            </a>
        </div>

        <a href="index.php" class="btn-home">← Kembali ke Halaman Utama</a>
    </div>

</body>
</html>