<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asisten AI - Toko Baju Ganggasari</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; color: #333; min-height: 100vh; position: relative; overflow-x: hidden; }
        body::before { content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -2; background-image: url('baju.jpg.jpeg'); background-size: cover; background-position: center; filter: blur(10px); transform: scale(1.1); }
        body::after { content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: -1; background: rgba(0, 0, 0, 0.4); }
        nav { background: #2c3e50; padding: 15px 40px; display: flex; gap: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        nav a { color: #ecf0f1; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; text-transform: uppercase; }
        nav a:hover { color: #1abc9c; }
        .container { padding: 40px; max-width: 800px; margin: 0 auto; }
        .chat-card { background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
        h2 { color: #2c3e50; border-left: 5px solid #1abc9c; padding-left: 15px; margin-bottom: 20px; font-weight: 700; }
        textarea { width: 100%; height: 120px; padding: 15px; border-radius: 10px; border: 1px solid #ddd; margin-bottom: 15px; font-family: inherit; resize: none; box-sizing: border-box; font-size: 15px; }
        button { background-color: #2c3e50; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; width: 100%; font-size: 16px; }
        button:hover { background-color: #1abc9c; }
        .response-box { margin-top: 30px; padding: 20px; background: #f1fdf9; border-left: 5px solid #1abc9c; border-radius: 8px; line-height: 1.6; color: #444; }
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
    <div class="chat-card">
        <h2>🤖 Asisten Fashion Ganggasari</h2>
        <p>Halo Angga! Silakan tanya apa saja di sini.</p>

        <form method="POST">
            <textarea name="pertanyaan" placeholder="Ketik pertanyaanmu..." required></textarea>
            <button type="submit" name="submit_ai">Tanya Gemini AI</button>
        </form>

        <?php
        if (isset($_POST['submit_ai'])) {
            $pertanyaan = $_POST['pertanyaan'];
            $apiKey = "AIzaSyBZGgv1RwrUhoU1ow1yfCR6xF6YsxPXbLY"; 

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

            $data = [
                "contents" => [
                    ["parts" => [["text" => "Kamu asisten di Toko Baju Ganggasari. Jawab ini: " . $pertanyaan]]]
                ]
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            // --- BAGIAN PENTING: MENGATASI MASALAH SSL ---
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            
            $response = curl_exec($ch);
            
            if (curl_errno($ch)) {
                echo "<div class='response-box' style='color:red;'>Error: " . curl_error($ch) . "</div>";
            } else {
                $result = json_decode($response, true);
                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    $jawaban = $result['candidates'][0]['content']['parts'][0]['text'];
                    echo "<div class='response-box'>";
                    echo "<strong>Jawaban AI:</strong><br>" . nl2br(htmlspecialchars($jawaban));
                    echo "</div>";
                } else {
                    echo "<div class='response-box'>Google tidak merespon. Cek API Key atau kuota harian.</div>";
                }
            }
            curl_close($ch);
        }
        ?>
    </div>
</div>
</body>
</html>