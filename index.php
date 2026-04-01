<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir OOP - Glassmorphism (Army & Dark Blue)</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* PERUBAHAN DISINI: Background gradasi Hijau Army & Biru Gelap */
            background: linear-gradient(135deg, #0B1D2E, #1F3B4D, #4A5D23, #2B3A1A);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #fff;
        }

        /* Animasi Background Bergerak */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* EFEK GLASSMORPHISM UTAMA */
        .card {
            background: rgba(255, 255, 255, 0.1); /* Transparan */
            backdrop-filter: blur(15px); /* Efek Blur Kaca */
            -webkit-backdrop-filter: blur(15px); /* Support Safari */
            border: 1px solid rgba(255, 255, 255, 0.2); /* Pantulan pinggiran kaca dikurangi sedikit agar elegan */
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5); /* Bayangan dihitamkan sedikit karena background gelap */
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 20px;
        }

        h2 { 
            text-align: center; 
            margin-top: 0;
            margin-bottom: 30px; 
            font-weight: 600;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        label { 
            font-size: 14px; 
            margin-bottom: 8px; 
            display: block; 
            font-weight: 300;
        }

        /* Form Input efek Glass */
        input, select {
            width: 100%; 
            padding: 15px; 
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.05); /* Sedikit transparan */
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px; 
            font-size: 15px;
            color: #fff;
            transition: all 0.3s ease;
            outline: none;
        }

        /* Mengubah warna teks placeholder */
        input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input:focus, select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
        }

        /* Dropdown options agar bisa dibaca */
        option {
            background-color: #1F3B4D; /* Disamakan dengan tone warna gelap */
            color: white;
        }

        /* Tombol efek Glass menyala */
        button {
            width: 100%; 
            background: rgba(255, 255, 255, 0.15); /* Dibuat sedikit lebih transparan */
            color: white;
            padding: 15px; 
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        button:hover { 
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        /* Kotak Hasil efek Glass */
        .hasil-container {
            display: none;
            margin-top: 30px; 
            padding: 20px; 
            background: rgba(0, 0, 0, 0.3); /* Dibuat sedikit lebih gelap */
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px; 
            line-height: 1.6;
            font-size: 15px;
            font-weight: 300;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.5s ease forwards;
        }

        .hasil-container.tampil {
            display: block;
        }

        .hasil-container hr { 
            border: 0; 
            border-top: 1px solid rgba(255, 255, 255, 0.2); 
            margin: 15px 0; 
        }

        .hasil-container b {
            font-weight: 600;
            color: #A3C96A; /* Warna hijau army muda / pistachio untuk teks total bayar agar kontras */
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Form Pembayaran</h2>
        
        <form id="formPembayaran">
            <label>Nominal Belanja (Rp):</label>
            <input type="number" id="jumlah" name="jumlah" required min="1" placeholder="Contoh: 100000">

            <label>Pilih Metode Pembayaran:</label>
            <select id="metode" name="metode" required>
                <option value="transfer">Transfer Bank</option>
                <option value="ewallet">E-Wallet</option>
                <option value="qris">QRIS</option>
                <option value="cod">Cash on Delivery (COD)</option>
                <option value="va">Virtual Account (VA)</option>
            </select>

            <button type="submit" id="btnProses">Proses Transaksi</button>
        </form>

        <div id="tempatHasil" class="hasil-container"></div>
    </div>

    <script>
        // Logika pengiriman data menggunakan Fetch API (Tanpa Reload)
        document.getElementById('formPembayaran').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const jumlah = document.getElementById('jumlah').value;
            const metode = document.getElementById('metode').value;
            const tempatHasil = document.getElementById('tempatHasil');
            const btnProses = document.getElementById('btnProses');

            // Ganti teks tombol saat loading
            btnProses.textContent = "Memproses...";

            const formData = new FormData();
            formData.append('jumlah', jumlah);
            formData.append('metode', metode);

            // Mengirim ke file proses.php
            fetch('proses.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Menampilkan hasil
                tempatHasil.innerHTML = data;
                
                // Menghapus kelas 'tampil' lalu menambahkannya lagi untuk trigger animasi
                tempatHasil.classList.remove('tampil');
                void tempatHasil.offsetWidth; // trigger reflow
                tempatHasil.classList.add('tampil');
                
                // Kembalikan teks tombol
                btnProses.textContent = "Proses Transaksi";
            })
            .catch(error => {
                tempatHasil.innerHTML = "Terjadi kesalahan sistem.";
                tempatHasil.classList.add('tampil');
                btnProses.textContent = "Proses Transaksi";
            });
        });
    </script>
</body>
</html>