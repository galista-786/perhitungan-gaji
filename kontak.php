<?php
// =======================
// HANDLE FORM SEND EMAIL
// =======================
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Email tujuan
    $to = "galista114@gmail.com";

    // Subjek email
    $email_subject = "Pesan Baru dari Kontak Taaho Tools: $subject";

    // Isi email
    $email_body = "
Nama Pengirim : $name
Email Pengirim: $email
Subjek        : $subject
------------------------------------
Pesan:
$message
";

    // Header email
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Kirim email
    if (mail($to, $email_subject, $email_body, $headers)) {
        $success = "Pesan berhasil dikirim! Kami akan membalas ke email Anda.";
    } else {
        $error = "Gagal mengirim pesan. Pastikan server mail hosting aktif.";
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak – Taaho Tools | Hubungi Kami</title>

    <meta name="description"
        content="Hubungi Taaho Tools untuk pertanyaan, dukungan teknis, saran fitur, dan kemitraan. Kami siap membantu melalui email dan formulir kontak.">

    <meta name="keywords"
        content="kontak taaho tools, hubungi taaho, support kalkulator gaji, galista haidir, dukungan teknis, taaho indonesia">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://tools.taaho.id/kontak.php">

    <!-- Open Graph -->
    <meta property="og:title" content="Kontak – Taaho Tools">
    <meta property="og:description"
        content="Hubungi tim Taaho Tools untuk pertanyaan atau dukungan teknis terkait kalkulator gaji & THR.">
    <meta property="og:url" content="https://tools.taaho.id/kontak.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Taaho Tools">
    <meta property="og:image" content="https://taaho.id/assets/img/taaho-tools-cover.jpg">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Kontak – Taaho Tools">
    <meta name="twitter:description"
        content="Hubungi Tim Taaho Tools untuk dukungan teknis, permintaan fitur, dan pertanyaan umum.">

    <!-- Structured Data JSON-LD (WebPage) -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ContactPage",
            "name": "Kontak – Taaho Tools",
            "url": "https://tools.taaho.id/kontak.php",
            "description": "Halaman kontak resmi Taaho Tools untuk pertanyaan, dukungan teknis, dan permintaan fitur.",
            "publisher": {
                "@type": "Organization",
                "name": "Taaho.id",
                "url": "https://taaho.id",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://taaho.id/assets/img/logo.png"
                }
            },
            "creator": {
                "@type": "Person",
                "name": "Galista Haidir"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "customer support",
                "email": "galista114@gmail.com",
                "availableLanguage": "id"
            }
        }
    </script>

    <link rel="icon" type="image/png" href="icon.png">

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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        /* Navigation */
        .main-nav {
            background-color: var(--light-brown);
            padding: 0.8rem 0;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .nav-links a.active {
            background-color: var(--contrast-gold);
            color: var(--dark-brown);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 3rem 0;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h2 {
            color: var(--dark-brown);
            font-size: 2.2rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .page-header h2:after {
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

        .page-header p {
            max-width: 700px;
            margin: 1.5rem auto 0;
            color: var(--dark-gray);
            font-size: 1.1rem;
        }

        /* Contact Layout */
        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        /* Contact Info Section */
        .contact-info-section {
            background-color: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: var(--shadow);
        }

        .contact-info-section h3 {
            color: var(--dark-brown);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--contrast-cream);
        }

        .contact-methods {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-method {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .contact-icon {
            background-color: var(--contrast-teal);
            color: var(--white);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.3rem;
        }

        .contact-details h4 {
            color: var(--dark-brown);
            margin-bottom: 0.5rem;
        }

        .contact-details p {
            color: var(--dark-gray);
            margin-bottom: 0.3rem;
        }

        .contact-link {
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .contact-link:hover {
            color: var(--contrast-teal);
            text-decoration: underline;
        }

        /* Business Hours */
        .hours-list {
            list-style: none;
            margin-top: 1rem;
        }

        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .hours-list li:last-child {
            border-bottom: none;
        }

        .day {
            font-weight: 500;
        }

        /* Contact Form Section */
        .contact-form-section {
            background-color: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: var(--shadow);
        }

        .contact-form-section h3 {
            color: var(--dark-brown);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--contrast-cream);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--contrast-teal);
            box-shadow: 0 0 0 3px rgba(32, 178, 170, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            background-color: var(--primary-brown);
            color: var(--white);
            padding: 12px 30px;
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
        }

        .btn-block {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
        }

        /* FAQ Section */
        .faq-section {
            background-color: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            margin-top: 2rem;
            box-shadow: var(--shadow);
        }

        .faq-section h3 {
            color: var(--dark-brown);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--contrast-cream);
        }

        .faq-item {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
        }

        .faq-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .faq-question {
            color: var(--dark-brown);
            font-weight: 600;
            margin-bottom: 0.8rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:after {
            content: '+';
            font-size: 1.2rem;
            color: var(--contrast-teal);
            transition: transform 0.3s ease;
        }

        .faq-question.active:after {
            content: '-';
        }

        .faq-answer {
            color: var(--dark-gray);
            display: none;
        }

        /* Map Section */
        .map-section {
            margin-top: 2rem;
            background-color: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: var(--shadow);
        }

        .map-section h3 {
            color: var(--dark-brown);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--contrast-cream);
        }

        .map-placeholder {
            background-color: var(--contrast-cream);
            height: 300px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--dark-brown);
        }

        .map-placeholder i {
            font-size: 3rem;
            color: var(--primary-brown);
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background-color: var(--dark-brown);
            color: var(--white);
            padding: 2.5rem 0 1.5rem;
            margin-top: auto;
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
        @media (max-width: 992px) {
            .contact-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }

            .page-header h2 {
                font-size: 1.8rem;
            }

            .contact-info-section,
            .contact-form-section,
            .faq-section,
            .map-section {
                padding: 1.5rem;
            }

            .footer-content {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>


    <?php if ($success): ?>
        <div style="padding:10px; background:#d4edda; color:#155724; margin:20px; border-radius:5px;">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="padding:10px; background:#f8d7da; color:#721c24; margin:20px; border-radius:5px;">
            <?= $error ?>
        </div>
    <?php endif; ?>
    <!-- Header -->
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
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="tentang-kami.html">Tentang Kami</a></li>
                <li><a href="kebijakan-privasi.html">Kebijakan Privasi</a></li>
                <li><a href="syarat-penggunaan.html">Syarat Penggunaan</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <div class="page-header">
            <h2 style="margin-top: 20px;">Hubungi Kami</h2>
            <p>Kami siap membantu Anda. Jangan ragu untuk menghubungi kami melalui berbagai saluran yang tersedia.</p>
        </div>

        <div class="contact-layout">
            <!-- Contact Information -->
            <div class="contact-info-section">
                <h3>Informasi Kontak</h3>
                <div class="contact-methods">
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p><a href="mailto:galista114@gmail.com" class="contact-link">galista114@gmail.com</a></p>
                            </p>
                            <p>Respon dalam 1-2 hari kerja</p>
                        </div>
                    </div>

                    <!-- <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Telepon</h4>
                            <p><a href="tel:+622112345678" class="contact-link">+62 21 1234 5678</a></p>
                            <p>Senin-Jumat: 09:00-17:00 WIB</p>
                        </div>
                    </div>-->

                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Domain Utama Taaho.id</h4>
                            <p><a href="https://taaho.id/" class="contact-link">Taaho.id</a></p>
                        </div>
                    </div>
                </div>

                <h4 style="margin-top: 2rem;">Jam Operasional</h4>
                <ul class="hours-list">
                    <li><span class="day">Senin - Jumat</span> <span>09:00 - 17:00 WIB</span></li>
                    <li><span class="day">Sabtu</span> <span>09:00 - 12:00 WIB</span></li>
                    <li><span class="day">Minggu & Hari Libur</span> <span>Tutup</span></li>
                </ul>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-section">
                <h3>Kirim Pesan</h3>
                <form id="contactForm">
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email *</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek *</label>
                        <select id="subject" class="form-control" required>
                            <option value="">Pilih subjek...</option>
                            <option value="support">Dukungan Teknis</option>
                            <option value="feature">Permintaan Fitur</option>
                            <option value="partnership">Kemitraan</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan *</label>
                        <textarea id="message" class="form-control" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-block">Kirim Pesan</button>
                </form>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section" style="margin-bottom : 40px">
            <h3>Pertanyaan yang Sering Diajukan</h3>

            <div class="faq-item">
                <div class="faq-question">Berapa lama waktu respon untuk pertanyaan melalui formulir kontak?</div>
                <div class="faq-answer">Kami biasanya merespon dalam 1-2 hari kerja. Untuk pertanyaan mendesak, silakan
                    hubungi nomor telepon kami selama jam operasional.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Apakah saya bisa mengajukan permintaan fitur baru untuk kalkulator?</div>
                <div class="faq-answer">Tentu! Kami sangat menghargai masukan dari pengguna. Silakan kirim detail
                    permintaan fitur Anda melalui formulir kontak dengan memilih subjek "Permintaan Fitur".</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Apakah Taaho Tools tersedia dalam bahasa selain Bahasa Indonesia?</div>
                <div class="faq-answer">Saat ini, Taaho Tools hanya tersedia dalam Bahasa Indonesia karena fokus kami
                    pada pasar Indonesia dan regulasi ketenagakerjaan setempat.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Bagaimana cara melaporkan bug atau masalah teknis?</div>
                <div class="faq-answer">Silakan kirim laporan bug melalui formulir kontak dengan subjek "Dukungan
                    Teknis". Sertakan detail seperti browser yang digunakan, perangkat, dan langkah-langkah untuk
                    mereproduksi masalah.</div>
            </div>
        </div>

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

    <script>
        // FAQ Toggle Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const isActive = question.classList.contains('active');

                // Close all other answers
                document.querySelectorAll('.faq-question').forEach(q => {
                    q.classList.remove('active');
                    q.nextElementSibling.style.display = 'none';
                });

                // If this wasn't active, open it
                if (!isActive) {
                    question.classList.add('active');
                    answer.style.display = 'block';
                }
            });
        });

        // Form Submission Handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;

            // In a real application, you would send this data to a server
            // For this example, we'll just show an alert
            alert(`Terima kasih ${name}! Pesan Anda telah diterima. Kami akan menghubungi Anda di ${email} segera.`);

            // Reset form
            this.reset();
        });

        // Open first FAQ by default
        document.querySelector('.faq-question').click();
    </script>
</body>

</html>