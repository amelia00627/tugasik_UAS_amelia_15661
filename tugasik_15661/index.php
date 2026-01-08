<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di TUGASIK</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Pengaturan khusus elemen di Landing Page */
        .hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            text-align: center;
            padding: 40px 20px;
        }

        .hero h1 { 
            font-size: 3.5rem; 
            color: var(--accent); 
            margin-bottom: 10px; 
        }

        .hero p { 
            font-size: 1.2rem; 
            max-width: 700px; 
            margin-bottom: 30px; 
            opacity: 0.9; 
            line-height: 1.6; 
        }
        
        .cta-button {
            background: var(--accent);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4);
        }

        .cta-button:hover { 
            transform: translateY(-5px); 
            filter: brightness(1.1); 
        }

        /* Styling bagian informasi fitur */
        .info-section {
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 30px 30px 0 0;
            margin-top: 20px;
        }

        body.dark-mode .info-section { 
            background: rgba(0, 0, 0, 0.2); 
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: 40px auto;
        }

        .info-card {
            padding: 20px;
            text-align: center;
        }

        .info-card h3 { 
            color: var(--accent); 
            margin-bottom: 15px; 
        }

        .info-card p { 
            font-size: 0.95rem; 
            opacity: 0.8; 
        }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>

    <header>
        <div class="header-content">
            <div class="logo-area">
                <h1>TUGASIK</h1>
                <p>Solusi Manajemen Tugas & Jadwal Kuliah</p>
            </div>
            <div class="mode-buttons">
                <button id="lightBtn">Light</button>
                <button id="darkBtn">Dark</button>
            </div>
        </div>
    </header>

    <main>
        <div class="hero">
            <h1>Atur Jadwal Kuliah dan Tugas<br>dalam Satu Tempat</h1>
            <p>
                <b>Sering lupa jadwal kuliah? Tugas numpuk dan deadline sering terlewat?</b> <br> 
                TUGASIK hadir sebagai platform manajemen akademik yang dirancang khusus untuk mahasiswa agar tetap produktif!
            </p>
            <a href="login.php" class="cta-button">Mulai Sekarang Juga</a>

            <div class="info-grid">
                <div class="info-card">
                    <h3>📅 Jadwal Terintegrasi</h3>
                    <p>Catat mata kuliah, jam, dan ruangan dalam satu tabel yang mudah dibaca di mana saja.</p>
                </div>
                <div class="info-card">
                    <h3>📝 Manajemen Tugas</h3>
                    <p>Pantau deadline tugasmu. Urutkan berdasarkan waktu terdekat agar tidak ada yang terlewat.</p>
                </div>
                <div class="info-card">
                    <h3>🔒 Ruang Privat</h3>
                    <p>Data aman. Setiap mahasiswa memiliki dashboard pribadi yang dilindungi sistem login.</p>
                </div>
            </div>
        </div>

        <section class="info-section">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h2>Mengapa Memilih TUGASIK?</h2>
                <p style="margin-top: 20px;">
                    Karena TUGASIK dirancang untuk kemudahan navigasi. 
                    Kelola jadwal kuliah, catat tugas, dan pantau deadline dengan tampilan yang rapi dan responsif.
                </p>
            </div>
        </section>
    </main>

    <footer>
        © 2026 TUGASIK — Created by Amelia Ramadhani
    </footer>

    <script src="script.js"></script>
</body>
</html>