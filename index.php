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
            background: linear-gradient(135deg, #0B1D2E, #1F3B4D, #4A5D23, #2B3A1A);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #fff;
            padding: 20px; /* Tambahan padding agar saat layar kecil tidak mentok */
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px); 
            border: 1px solid rgba(255, 255, 255, 0.2); 
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5); 
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 20px;
            max-height: 95vh;
            overflow-y: auto; /* Agar form bisa di-scroll jika riwayat panjang */
        }

        /* Styling Scrollbar pada Card */
        .card::-webkit-scrollbar { width: 6px; }
        .card::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 10px; }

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

        input, select {
            width: 100%; 
            padding: 15px; 
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.05); 
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px; 
            font-size: 15px;
            color: #fff;
            transition: all 0.3s ease;
            outline: none;
        }

        input::placeholder { color: rgba(255, 255, 255, 0.5); }

        input:focus, select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
        }

        option { background-color: #1F3B4D; color: white; }

        button {
            width: 100%; 
            background: rgba(255, 255, 255, 0.15); 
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

        .hasil-container {
            display: none;
            margin-top: 30px; 
            padding: 20px; 
            background: rgba(0, 0, 0, 0.3); 
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px; 
            line-height: 1.6;
            font-size: 15px;
            font-weight: 300;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.5s ease forwards;
        }

        .hasil-container.tampil { display: block; }
        .hasil-container hr { border: 0; border-top: 1px solid rgba(255, 255, 255, 0.2); margin: 15px 0; }
        .hasil-container b { font-weight: 600; color: #A3C96A; }

        /* ================= BAGIAN RIWAYAT ================= */
        .riwayat-wrapper {
            margin-top: 30px;
            border-top: 1px dashed rgba(255, 255, 255, 0.3);
            padding-top: 20px;
            display: none; /* Awalnya disembunyikan jika kosong */
        }

        .riwayat-wrapper h3 {
            font-size: 16px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
            color: #A3C96A;
        }

        .list-riwayat {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
        }

        .item-riwayat {
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
            line-height: 1.5;
            font-weight: 300;
        }

        .item-riwayat b { color: #A3C96A; }
        .item-riwayat hr { border: 0; border-top: 1px solid rgba(255, 255, 255, 0.15); margin: 10px 0; }

        .btn-hapus {
            background: rgba(220, 53, 69, 0.3); /* Warna merah transparan */
            border-color: rgba(220, 53, 69, 0.5);
            font-size: 14px;
            padding: 10px;
        }

        .btn-hapus:hover {
            background: rgba(220, 53, 69, 0.5);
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

        <div id="riwayatWrapper" class="riwayat-wrapper">
            <h3>Riwayat Transaksi</h3>
            <div id="listRiwayat" class="list-riwayat">
                </div>
            <button id="btnHapusRiwayat" class="btn-hapus">Hapus Riwayat</button>
        </div>
    </div>

    <script>
        // Fungsi untuk mengambil dan menampilkan riwayat dari Local Storage
        function renderRiwayat() {
            // Ambil data dari localStorage, jika kosong jadikan array kosong []
            let dataRiwayat = JSON.parse(localStorage.getItem('riwayatKasir')) || [];
            const listRiwayat = document.getElementById('listRiwayat');
            const riwayatWrapper = document.getElementById('riwayatWrapper');

            // Kosongkan container sebelum diisi ulang
            listRiwayat.innerHTML = '';

            if (dataRiwayat.length > 0) {
                riwayatWrapper.style.display = 'block'; // Tampilkan bagian riwayat
                
                // Looping data riwayat untuk dibuatkan elemen HTML
                dataRiwayat.forEach(item => {
                    let divItem = document.createElement('div');
                    divItem.className = 'item-riwayat';
                    divItem.innerHTML = item;
                    listRiwayat.appendChild(divItem);
                });
            } else {
                riwayatWrapper.style.display = 'none'; // Sembunyikan jika kosong
            }
        }

        // Panggil renderRiwayat saat halaman pertama kali dimuat
        renderRiwayat();

        document.getElementById('formPembayaran').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const jumlah = document.getElementById('jumlah').value;
            const metode = document.getElementById('metode').value;
            const tempatHasil = document.getElementById('tempatHasil');
            const btnProses = document.getElementById('btnProses');

            btnProses.textContent = "Memproses...";

            const formData = new FormData();
            formData.append('jumlah', jumlah);
            formData.append('metode', metode);

            fetch('proses.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // 1. Tampilkan di Kotak Hasil Atas
                tempatHasil.innerHTML = data;
                tempatHasil.classList.remove('tampil');
                void tempatHasil.offsetWidth;
                tempatHasil.classList.add('tampil');
                
                // 2. Simpan ke Local Storage
                let dataRiwayat = JSON.parse(localStorage.getItem('riwayatKasir')) || [];
                dataRiwayat.unshift(data); // Tambahkan data baru di urutan paling atas (unshift)
                localStorage.setItem('riwayatKasir', JSON.stringify(dataRiwayat));
                
                // 3. Update tampilan riwayat di bawah
                renderRiwayat();

                btnProses.textContent = "Proses Transaksi";
            })
            .catch(error => {
                tempatHasil.innerHTML = "Terjadi kesalahan sistem.";
                tempatHasil.classList.add('tampil');
                btnProses.textContent = "Proses Transaksi";
            });
        });

        // Event listener untuk tombol Hapus Riwayat
        document.getElementById('btnHapusRiwayat').addEventListener('click', function() {
            if (confirm('Yakin ingin menghapus semua riwayat transaksi?')) {
                localStorage.removeItem('riwayatKasir'); // Hapus dari memori browser
                renderRiwayat(); // Refresh tampilan riwayat
                
                // Sembunyikan juga kotak hasil terakhir jika ada
                document.getElementById('tempatHasil').classList.remove('tampil');
            }
        });
    </script>
</body>
</html>