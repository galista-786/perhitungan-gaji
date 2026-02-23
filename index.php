<?php
session_start(); // WAJIB

$counterFile = "counter.txt";

// Jika file counter belum ada, buat dengan nilai 0
if (!file_exists($counterFile)) {
    file_put_contents($counterFile, 0);
}

// Ambil nilai sekarang
$counter = (int) file_get_contents($counterFile);

/*
    🔥 Cek apakah user sudah dihitung di session
    Jika belum → tambahkan counter +1
*/
if (!isset($_SESSION['visited'])) {
    $counter++;
    file_put_contents($counterFile, $counter);
    $_SESSION['visited'] = true; // tandai sebagai sudah dihitung
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ==========================
         BASIC SEO 
    =========================== -->
    <title>Kalkulator Gaji & THR Indonesia | Taaho Tools by Galista Haidir</title>

    <meta name="description"
        content="Taaho Tools adalah platform kalkulator gaji & THR Indonesia yang dibuat oleh Galista Haidir. Hitung gaji bulanan, harian, per jam, hingga THR sesuai aturan ketenagakerjaan Indonesia. Cepat, akurat, responsif.">

    <meta name="keywords"
        content="kalkulator gaji, hitung gaji, konversi gaji bulanan, gaji harian, gaji per jam, hitung THR, kalkulator THR, peraturan ketenagakerjaan, taaho, Galista Haidir">

    <meta name="author" content="Galista Haidir">
    <meta name="robots" content="index, follow">

    <!-- Canonical -->
    <link rel="canonical" href="https://taaho.id/">

    <!-- ==========================
         SOCIAL MEDIA / OPEN GRAPH
    =========================== -->
    <meta property="og:title" content="Kalkulator Gaji & THR Indonesia – Taaho Tools">
    <meta property="og:description"
        content="Hitung semua jenis gaji dan THR berdasarkan aturan ketenagakerjaan Indonesia. Dibuat oleh Galista Haidir. Cepat, akurat, dan responsif.">
    <meta property="og:url" content="https://taaho.id/">
    <meta property="og:site_name" content="Taaho Tools">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://taaho.id/assets/img/thumbnail-taaho-tools.png">

    <!-- ==========================
         TWITTER CARD
    =========================== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Kalkulator Gaji & THR Indonesia – Taaho Tools">
    <meta name="twitter:description" content="Platform kalkulator gaji terlengkap di Indonesia. Buatan Galista Haidir.">
    <meta name="twitter:image" content="https://taaho.id/assets/img/thumbnail-taaho-tools.png">

    <!-- ==========================
         STRUCTURED DATA / SCHEMA
    =========================== -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Taaho Tools",
            "url": "https://taaho.id/",
            "description": "Platform kalkulator gaji & THR Indonesia untuk konversi gaji bulanan, harian, per jam, dan THR sesuai aturan ketenagakerjaan. Dibuat oleh Galista Haidir.",
            "creator": {
                "@type": "Person",
                "name": "Galista Haidir"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Taaho.id",
                "url": "https://taaho.id/"
            }
        }
    </script>

    <!-- ==========================
         FAVICON
    =========================== -->
    <link rel="icon" type="image/png" href="icon.png">

    <!-- ==========================
         FONT & ICONS
    =========================== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --dark-brown: #654321;
            --contrast-cream: #FFF8DC;
            --contrast-gold: #D4AF37;
            --contrast-teal: #20B2AA;
            --light-gray: #F5F5F5;
            --dark-gray: #333333;
            --white: #FFFFFF;
            --shadow: 0 4px 12px rgba(139, 69, 19, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(to right, var(--primary-brown), var(--dark-brown));
            color: var(--white);
            padding: 1.5rem 0;
            box-shadow: var(--shadow);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 2.2rem;
            color: var(--contrast-gold);
        }

        .logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo span {
            color: var(--contrast-gold);
        }

        .tagline {
            font-size: 1rem;
            opacity: 0.9;
            margin-top: 5px;
        }

        .counter-box {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .counter-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .counter-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--contrast-gold);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(255, 248, 220, 0.9), rgba(255, 248, 220, 0.9)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="%238B4513" opacity="0.05"/></svg>');
            padding: 3rem 0;
            text-align: center;
        }

        .hero h2 {
            color: var(--dark-brown);
            font-size: 2.2rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            color: var(--dark-gray);
        }

        /* Calculator Grid */
        .section-title {
            text-align: center;
            margin: 3rem 0 1.5rem;
            color: var(--dark-brown);
            font-size: 1.8rem;
            position: relative;
        }

        .section-title:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background-color: var(--contrast-teal);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .calculators-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 3rem;
        }

        .calculator-card {
            background-color: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 5px solid var(--contrast-teal);
        }

        .calculator-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(139, 69, 19, 0.2);
        }

        .calculator-icon {
            background-color: var(--primary-brown);
            color: var(--white);
            font-size: 2.5rem;
            padding: 1.5rem;
            text-align: center;
        }

        .calculator-content {
            padding: 1.5rem;
        }

        .calculator-title {
            color: var(--dark-brown);
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
        }

        .calculator-desc {
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .btn {
            display: inline-block;
            background-color: var(--primary-brown);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn:hover {
            background-color: var(--light-brown);
            color: var(--white);
        }

        .btn-teal {
            background-color: var(--contrast-teal);
        }

        .btn-teal:hover {
            background-color: #1a9c96;
        }

        /* Features Section */
        .features {
            background-color: var(--contrast-cream);
            padding: 3rem 0;
            margin: 3rem 0;
        }

        .features h3 {
            text-align: center;
            color: var(--dark-brown);
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .feature-item {
            text-align: center;
            padding: 1.5rem;
        }

        .feature-icon {
            background-color: var(--primary-brown);
            color: var(--white);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
        }

        .feature-title {
            color: var(--dark-brown);
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
        }

        /* SEO Content */
        .seo-content {
            padding: 2rem 0;
            max-width: 900px;
            margin: 0 auto;
        }

        .seo-content h3 {
            color: var(--dark-brown);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .seo-content p {
            margin-bottom: 1.2rem;
            text-align: justify;
        }

        /* Footer */
        footer {
            background-color: var(--dark-brown);
            color: var(--white);
            padding: 2.5rem 0 1.5rem;
            margin-top: 3rem;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 2rem;
        }

        .footer-column {
            flex: 1;
            min-width: 250px;
        }

        .footer-column h4 {
            color: var(--contrast-gold);
            margin-bottom: 1.2rem;
            font-size: 1.2rem;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 0.8rem;
        }

        .footer-column a {
            color: var(--contrast-cream);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column a:hover {
            color: var(--contrast-teal);
        }

        .copyright {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .hero h2 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .calculators-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header dengan Logo dan Counter -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-calculator"></i>
                    <div>
                        <h1>Taaho <span>Tools</span></h1>
                        <p class="tagline">Kalkulator Gaji & THR Indonesia</p>
                    </div>
                </div>
                <div class="counter-box">
                    <div class="counter-label">Total Pengunjung</div>
                    <div class="counter-value"><?php echo number_format($counter); ?></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Selamat Datang di Taaho Tools</h2>
            <p>Platform lengkap untuk menghitung dan mengkonversi gaji sesuai dengan peraturan ketenagakerjaan
                Indonesia. Dapatkan perhitungan yang akurat untuk gaji bulanan, harian, per jam, dan THR.</p>
        </div>
    </section>

    <!-- Main Content dengan Kalkulator -->
    <main class="container">
        <h2 class="section-title">Pilih Kalkulator yang Diperlukan</h2>

        <div class="calculators-grid">
            <!-- Kalkulator 1 -->
            <article class="calculator-card">
                <div class="calculator-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="calculator-content">
                    <h3 class="calculator-title">Konversi Gaji Bulanan</h3>
                    <p class="calculator-desc">Ubah gaji bulanan Anda ke bentuk harian, per jam, dan lainnya. Sangat
                        berguna untuk perhitungan lembur atau penggajian paruh waktu.</p>
                    <a href="bulan-ke-semua.html" class="btn">Gunakan Kalkulator</a>
                </div>
            </article>

            <!-- Kalkulator 2 -->
            <article class="calculator-card">
                <div class="calculator-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <div class="calculator-content">
                    <h3 class="calculator-title">Konversi Gaji Harian</h3>
                    <p class="calculator-desc">Konversikan upah harian ke bentuk bulanan, per jam, dan lainnya. Ideal
                        untuk pekerja harian atau freelancer.</p>
                    <a href="hari-ke-semua.html" class="btn">Gunakan Kalkulator</a>
                </div>
            </article>

            <!-- Kalkulator 3 -->
            <article class="calculator-card">
                <div class="calculator-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="calculator-content">
                    <h3 class="calculator-title">Konversi Gaji Per Jam</h3>
                    <p class="calculator-desc">Hitung upah per jam Anda ke bentuk bulanan, harian, dan lainnya. Cocok
                        untuk pekerja paruh waktu atau perhitungan lembur.</p>
                    <a href="jam-ke-semua.html" class="btn">Gunakan Kalkulator</a>
                </div>
            </article>

            <!-- Kalkulator 4 -->
            <article class="calculator-card">
                <div class="calculator-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <div class="calculator-content">
                    <h3 class="calculator-title">Kalkulator THR</h3>
                    <p class="calculator-desc">Hitung Tunjangan Hari Raya (THR) sesuai dengan peraturan pemerintah
                        Indonesia. Dapatkan perhitungan yang tepat dan sesuai hukum.</p>
                    <a href="hitung-thr.html" class="btn btn-teal">Hitung THR</a>
                </div>
            </article>
        </div>

        <!-- Features Section -->
        <section class="features">
            <div class="container">
                <h3>Mengapa Memilih Taaho Tools?</h3>
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4 class="feature-title">Akurat & Terpercaya</h4>
                        <p>Perhitungan berdasarkan peraturan ketenagakerjaan Indonesia yang berlaku.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="feature-title">Cepat & Mudah</h4>
                        <p>Antarmuka sederhana yang memudahkan Anda mendapatkan hasil dengan cepat.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="feature-title">Responsif</h4>
                        <p>Akses dari perangkat apapun: desktop, tablet, atau smartphone.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h4 class="feature-title">Aman & Privasi</h4>
                        <p>Data Anda tidak disimpan di server kami. Semua perhitungan bersifat lokal.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEO Content Section -->
        <section class="seo-content">
            <h3>Kalkulator Gaji & THR Indonesia - Taaho Tools</h3>
            <p>Taaho Tools menyediakan berbagai kalkulator gaji yang lengkap untuk kebutuhan perhitungan upah di
                Indonesia. Dengan platform ini, Anda dapat melakukan konversi gaji dari bulanan ke harian, dari harian
                ke per jam, dan sebaliknya dengan mudah dan akurat.</p>

            <p>Kalkulator THR kami membantu menghitung Tunjangan Hari Raya sesuai dengan Peraturan Menteri
                Ketenagakerjaan No. 6 Tahun 2016. Dapatkan perhitungan yang tepat untuk hak Anda sebagai pekerja di
                Indonesia.</p>

            <p>Setiap kalkulator di Taaho Tools dirancang dengan mempertimbangkan peraturan ketenagakerjaan terbaru di
                Indonesia. Kami terus memperbarui sistem kami untuk memastikan akurasi perhitungan sesuai dengan
                perkembangan hukum ketenagakerjaan.</p>

            <p>Gunakan kalkulator gaji kami untuk merencanakan keuangan, menghitung upah lembur, atau memverifikasi slip
                gaji Anda. Taaho Tools cocok untuk karyawan, freelancer, HR profesional, dan siapa saja yang membutuhkan
                perhitungan gaji yang akurat.</p>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>Taaho Tools</h4>
                    <p>Platform kalkulator gaji dan THR terlengkap di Indonesia. Memberikan solusi perhitungan yang
                        akurat dan mudah digunakan.</p>
                </div>

                <div class="footer-column">
                    <h4>Kalkulator</h4>
                    <ul>
                        <li><a href="bulan-ke-semua.html">Konversi Gaji Bulanan</a></li>
                        <li><a href="hari-ke-semua.html">Konversi Gaji Harian</a></li>
                        <li><a href="jam-ke-semua.html">Konversi Gaji Per Jam</a></li>
                        <li><a href="hitung-thr.html">Kalkulator THR</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="tentang-kami.html">Tentang Kami</a></li>
                        <li><a href="kebijakan-privasi.html">Kebijakan Privasi</a></li>
                        <li><a href="syarat-penggunaan.html">Syarat Penggunaan</a></li>
                        <li><a href="kontak.php">Kontak</a></li>
                    </ul>
                </div>
            </div>

            <div class="copyright">
                <p>&copy; 2025 Taaho Tools. Dibuat oleh <a href="https://taaho.id/"
                        style="text-decoration: none; color: #FFD700;">Galista Haidir | Taaho.id</a></p>
            </div>
        </div>
    </footer>
</body>

</html>