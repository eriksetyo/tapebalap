<?php
// about.php - Halaman Tentang Kami
$page_title = "Tentang Kami";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title><?php echo $page_title; ?> - Tape Balap Mas Boyyy</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding-top: 56px; /* Height navbar di mobile */
            background-color: #f8f9fa;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* ===== NAVBAR RESPONSIVE ===== */
        .navbar {
            background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 100%);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 8px 0;
            min-height: 56px;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: #ff6b35 !important;
            font-size: 1.1rem;
        }
        
        .navbar-toggler {
            border: none;
            padding: 5px 8px;
            font-size: 1.1rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        
        .navbar-collapse {
            background-color: #2c3e50;
            border-radius: 8px;
            margin-top: 10px;
            padding: 15px;
        }
        
        @media (min-width: 992px) {
            .navbar-collapse {
                background-color: transparent;
                margin-top: 0;
                padding: 0;
            }
            .navbar-brand {
                font-size: 1.3rem;
            }
        }
        
        .navbar-nav .nav-item {
            margin: 5px 0;
        }
        
        .navbar-nav .nav-link {
            padding: 10px 15px !important;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background-color: rgba(255, 107, 53, 0.1);
            color: #ff6b35 !important;
        }
        
        .navbar-nav .btn {
            margin-top: 10px;
            width: 100%;
            padding: 10px !important;
            font-weight: 600;
        }
        
        @media (min-width: 992px) {
            .navbar-nav .btn {
                width: auto;
                margin-top: 0;
                margin-left: 10px;
            }
            body {
                padding-top: 70px;
            }
        }
        
        /* ===== PAGE HEADER RESPONSIVE ===== */
        .page-header {
            background: linear-gradient(135deg, #ff6b35 0%, #e55a2b 100%);
            color: white;
            padding: 40px 15px;
            text-align: center;
            margin-top: -56px;
            padding-top: 100px;
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .page-header .lead {
            font-size: 1rem;
            margin-bottom: 0;
            opacity: 0.95;
            line-height: 1.5;
        }
        
        @media (min-width: 768px) {
            .page-header {
                padding: 60px 20px;
                padding-top: 120px;
                margin-bottom: 3rem;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .page-header .lead {
                font-size: 1.2rem;
            }
        }
        
        @media (min-width: 992px) {
            .page-header h1 {
                font-size: 3rem;
            }
            
            .page-header .lead {
                font-size: 1.4rem;
            }
        }
        
        /* ===== MAIN CONTENT RESPONSIVE ===== */
        .container {
            padding-left: 15px;
            padding-right: 15px;
            max-width: 100%;
        }
        
        @media (min-width: 576px) {
            .container {
                max-width: 540px;
            }
        }
        
        @media (min-width: 768px) {
            .container {
                max-width: 720px;
            }
        }
        
        @media (min-width: 992px) {
            .container {
                max-width: 960px;
            }
        }
        
        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }
        
        .py-4 {
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }
        
        @media (min-width: 768px) {
            .py-4 {
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }
        }
        
        /* ===== SECTION STYLES ===== */
        section {
            margin-bottom: 2.5rem;
        }
        
        h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1.5rem;
        }
        
        @media (min-width: 768px) {
            h2 {
                font-size: 2rem;
            }
        }
        
        p {
            line-height: 1.6;
            color: #555;
            margin-bottom: 1rem;
        }
        
        /* ===== HISTORY SECTION RESPONSIVE ===== */
        .history-section img {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .history-section img {
                margin-bottom: 0;
            }
        }
        
        /* ===== VISION MISSION RESPONSIVE ===== */
        .vision-mission {
            background-color: #fff8f5;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
        }
        
        .vision-mission h2 {
            text-align: center;
        }
        
        .vision-card, .mission-card {
            height: 100%;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .vision-card:hover, .mission-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .vision-card .card-body, .mission-card .card-body {
            padding: 1.5rem;
        }
        
        .vision-card i, .mission-card i {
            color: #ff6b35;
            margin-bottom: 1rem;
        }
        
        .vision-card h4, .mission-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }
        
        .vision-card p, .mission-card ul {
            font-size: 0.95rem;
            color: #666;
            line-height: 1.6;
        }
        
        .mission-card ul {
            padding-left: 0;
            list-style-type: none;
        }
        
        .mission-card li {
            margin-bottom: 0.75rem;
            padding-left: 0;
        }
        
        .mission-card li i {
            color: #28a745;
            margin-right: 10px;
            font-size: 0.9rem;
        }
        
        @media (min-width: 768px) {
            .vision-mission {
                padding: 2rem;
            }
            
            .vision-card .card-body, .mission-card .card-body {
                padding: 2rem;
            }
        }
        
        /* ===== TEAM SECTION RESPONSIVE ===== */
        .team-section h2 {
            text-align: center;
        }
        
        .team-member {
            text-align: center;
            padding: 1.5rem 1rem;
            margin-bottom: 1.5rem;
        }
        
        .team-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b35 0%, #e55a2b 100%);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 2.5rem;
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
        }
        
        .team-member h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .team-member .text-muted {
            font-size: 0.9rem;
            color: #666;
        }
        
        @media (min-width: 768px) {
            .team-member {
                padding: 2rem 1rem;
            }
            
            .team-avatar {
                width: 150px;
                height: 150px;
                font-size: 3.5rem;
            }
            
            .team-member h5 {
                font-size: 1.2rem;
            }
        }
        
        /* ===== BUTTON STYLES ===== */
        .btn-primary {
            background: linear-gradient(135deg, #ff6b35 0%, #e55a2b 100%);
            border: none;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
            background: linear-gradient(135deg, #e55a2b 0%, #ff6b35 100%);
        }
        
        .btn-outline-primary {
            border-color: #ff6b35;
            color: #ff6b35;
        }
        
        .btn-outline-primary:hover {
            background-color: #ff6b35;
            border-color: #ff6b35;
        }
        
        .btn-warning {
            background: #ffc107;
            border-color: #ffc107;
            color: #212529;
            font-weight: 600;
        }
        
        /* ===== FOOTER RESPONSIVE (SAMA DENGAN INDEX.PHP) ===== */
        footer {
            background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 100%);
            color: white;
            margin-top: auto;
        }
        
        footer h4, footer h5 {
            color: #fff;
            font-weight: 600;
        }
        
        footer a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        footer a:hover {
            color: #ff6b35;
            padding-left: 5px;
        }
        
        /* Social Media Icons */
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            margin-right: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            color: white;
            font-size: 1.1rem;
        }
        
        .social-icon:hover {
            transform: translateY(-5px) scale(1.1);
        }
        
        .instagram-bg {
            background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
        }
        
        .tiktok-bg {
            background: linear-gradient(45deg, #000000, #25F4EE, #FE2C55);
        }
        
        .facebook-bg {
            background: #1877F2;
        }
        
        .whatsapp-bg {
            background: #25D366;
        }
        
        .social-media small {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        
        /* WhatsApp Order Box */
        .whatsapp-order {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 1rem;
        }
        
        .whatsapp-order i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .whatsapp-order h5 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .whatsapp-order p {
            font-size: 0.85rem;
            opacity: 0.95;
            margin-bottom: 1rem;
        }
        
        .whatsapp-order .btn {
            padding: 8px 20px;
            font-size: 0.85rem;
        }
        
        /* Footer Columns */
        footer .col-md-6,
        footer .col-lg-4,
        footer .col-lg-3,
        footer .col-lg-2 {
            margin-bottom: 2rem;
        }
        
        @media (min-width: 768px) {
            footer .col-md-6,
            footer .col-lg-4,
            footer .col-lg-3,
            footer .col-lg-2 {
                margin-bottom: 0;
            }
            
            .whatsapp-order {
                margin-top: 0;
            }
        }
        
        /* Copyright */
        footer hr {
            margin: 2rem 0;
            opacity: 0.2;
        }
        
        /* ===== WHATSAPP FLOATING BUTTON RESPONSIVE ===== */
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }
        
        .whatsapp-btn {
            display: flex;
            align-items: center;
            background: #25D366;
            color: white;
            padding: 12px 18px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.3);
            transition: all 0.3s ease;
            min-width: 50px;
            max-width: 200px;
            overflow: hidden;
        }
        
        .whatsapp-btn:hover {
            background: #128C7E;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
            color: white;
            max-width: 200px;
        }
        
        .whatsapp-btn i {
            font-size: 22px;
            flex-shrink: 0;
        }
        
        .whatsapp-text {
            margin-left: 8px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s ease;
            flex-shrink: 0;
        }
        
        @media (min-width: 768px) {
            .whatsapp-float {
                bottom: 30px;
                right: 30px;
            }
            
            .whatsapp-btn {
                padding: 12px 22px;
            }
            
            .whatsapp-text {
                opacity: 0;
            }
            
            .whatsapp-btn:hover .whatsapp-text {
                opacity: 1;
            }
        }
        
        /* ===== BACK TO TOP BUTTON ===== */
        .back-to-top {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #ff6b35;
            color: white;
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            z-index: 999;
            box-shadow: 0 3px 10px rgba(255, 107, 53, 0.3);
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
            background: #e55a2b;
        }
        
        @media (min-width: 768px) {
            .back-to-top {
                bottom: 100px;
                right: 30px;
                width: 50px;
                height: 50px;
            }
        }
        
        /* ===== TOUCH FRIENDLY ===== */
        @media (hover: none) {
            .vision-card:hover, .mission-card:hover {
                transform: none;
            }
            
            .btn-primary:hover {
                transform: none;
            }
            
            .social-icon:hover {
                transform: none;
            }
            
            .whatsapp-btn:hover {
                transform: none;
            }
            
            .back-to-top:hover {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils me-2"></i>Tape Balap Mas Boyyy
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                    <li class="nav-item d-lg-none mt-2">
                        <a class="btn btn-warning w-100" href="products.php#order">Pesan Sekarang</a>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <a class="btn btn-warning ms-2" href="products.php#order">Pesan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="mb-3">Tentang Tape Balap Mas Boyyy</h1>
            <p class="lead">Menjaga Tradisi, Menyajikan Keautentikan</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- History -->
        <section class="mb-5 history-section">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1">
                    <h2 class="mb-3">Sejarah Kami</h2>
                    <p>Tape Balap Mas Boyyy lahir dari kecintaan mendalam terhadap cita rasa tradisional yang telah menjadi bagian tak terpisahkan dari budaya lokal sejak generasi ke generasi. Berawal dari usaha rumahan sederhana, kami memulai perjalanan ini dengan tekad menghadirkan tape singkong berkualitas yang tidak hanya lezat, tetapi juga membawa kenangan akan rasa autentik buatan rumah. Setiap proses produksi dilakukan dengan penuh ketelatenan, mulai dari pemilihan singkong terbaik hingga proses fermentasi yang dijaga secara cermat agar menghasilkan rasa manis, lembut, dan konsisten.<p>
                    <p>Nama “Balap” bukan sekadar nama, melainkan cerminan semangat kami untuk terus bergerak cepat dalam menghadirkan produk terbaik, berani berinovasi, dan tanggap terhadap kebutuhan pelanggan. Meski demikian, kami tetap berpegang teguh pada nilai-nilai tradisi dan resep turun-temurun yang menjadi ciri khas Tape Balap Mas Boyyy. Sementara itu, Mas Boyyy adalah sosok di balik perjuangan usaha ini—simbol kerja keras, keberanian memulai dari keterbatasan, serta komitmen tanpa henti untuk menjaga kualitas dan kepercayaan pelanggan.<p>
                    <p>Seiring berjalannya waktu, Tape Balap Mas Boyyy berkembang dari penjualan kecil-kecilan di lingkungan sekitar hingga mulai dikenal oleh lebih banyak pecinta tape. Kepercayaan pelanggan menjadi motivasi terbesar kami untuk terus meningkatkan kualitas produk dan pelayanan. Kami percaya bahwa rasa yang jujur, proses produksi yang higienis, serta pelayanan yang tulus adalah fondasi utama dalam membangun hubungan jangka panjang dengan pelanggan, sekaligus bentuk nyata komitmen kami dalam melestarikan kuliner tradisional agar tetap dicintai dan relevan bagi generasi masa kini maupun mendatang.<p>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0">
                    <img src='img/tape 1.jpg' width='500' height='600'
                         class="img-fluid rounded shadow" alt="Sejarah Kami" loading="lazy">
                </div>
            </div>
        </section>

        <!-- Vision & Mission -->
        <section class="vision-mission">
            <h2 class="mb-4">Visi & Misi</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 vision-card">
                        <div class="card-body text-center">
                            <i class="fas fa-bullseye fa-3x mb-3"></i>
                            <h4>Visi</h4>
                            <p>Menjadi produsen tape tradisional terdepan di Indonesia yang menjaga keaslian cita rasa sambil berinovasi untuk memenuhi kebutuhan pasar modern.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 mission-card">
                        <div class="card-body">
                            <i class="fas fa-tasks fa-3x mb-3"></i>
                            <h4>Misi</h4>
                            <ul>
                                <li><i class="fas fa-check me-2"></i> Menghasilkan tape singkong berkualitas tinggi dengan bahan pilihan dan proses produksi yang higienis.</li>
                                <li><i class="fas fa-check me-2"></i> Menjaga konsistensi rasa khas melalui resep tradisional yang terus disempurnakan.</li>
                                <li><i class="fas fa-check me-2"></i> Mengutamakan kepuasan pelanggan melalui pelayanan yang jujur, cepat, dan ramah.</li>
                                <li><i class="fas fa-check me-2"></i> Berinovasi dalam produk dan pemasaran agar tetap relevan dengan perkembangan zaman.</li>
                                <li><i class="fas fa-check me-2"></i> Mendukung perekonomian lokal dengan memberdayakan sumber daya dan potensi sekitar.</li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team -->
        <section class="team-section">
            <h2 class="mb-4">Tim Kami</h2>
            <div class="row">
                <div class="col-md-4 team-member">
                    <div class="team-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5>Boy Taperman</h5>
                    <p class="text-muted">Founder & Master Chef</p>
                </div>
                <div class="col-md-4 team-member">
                    <div class="team-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5>Erik Setyo Wibowo</h5>
                    <p class="text-muted">Marketing & Customer Service</p>
                </div>
                <div class="col-md-4 team-member">
                    <div class="team-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5>Dwi Wahyu Sri Utami</h5>
                    <p class="text-muted">Production Manager</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer dengan Social Media (SAMA DENGAN INDEX.PHP) -->
    <footer class="bg-dark text-white py-4 py-lg-5">
        <div class="container">
            <div class="row">
                <!-- Tentang Perusahaan -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h4 class="mb-3">
                        <i class="fas fa-utensils me-2"></i>Tape Balap Mas Boyyy
                    </h4>
                    <p class="mb-3">Menjual tape berkualitas dengan cita rasa autentik yang khas. Komitmen kami adalah memberikan yang terbaik untuk pelanggan.</p>
                    
                    <!-- Social Media Section -->
                    <div class="social-media">
                        <h5 class="mb-3">Ikuti Kami:</h5>
                        <div class="d-flex flex-wrap mb-3">
                            <!-- Instagram -->
                            <a href="https://instagram.com/tape_balapmasboyyyy" 
                               target="_blank" 
                               class="social-icon instagram-bg"
                               title="Instagram Tape Balap Mas Boyyy">
                                <i class="fab fa-instagram"></i>
                            </a>
                            
                            <!-- TikTok -->
                            <a href="https://tiktok.com/@tape_balapmasboyyyy" 
                               target="_blank" 
                               class="social-icon tiktok-bg"
                               title="TikTok Tape Balap Mas Boyyy">
                                <i class="fab fa-tiktok"></i>
                            </a>
                            
                            <!-- Facebook -->
                            <a href="https://facebook.com/tapebalapmasboy" 
                               target="_blank" 
                               class="social-icon facebook-bg"
                               title="Facebook Tape Balap Mas Boyyy">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            
                            <!-- WhatsApp -->
                            <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
                               target="_blank" 
                               class="social-icon whatsapp-bg"
                               title="WhatsApp Tape Balap Mas Boyyy">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                        
                        <!-- Username Media Sosial -->
                        <div>
                            <small class="text-light">
                                <i class="fab fa-instagram me-1"></i> @tape_balapmasboyyyy<br>
                                <i class="fab fa-tiktok me-1"></i> @tape_balapmasboyyyy<br>
                                <i class="fab fa-facebook me-1"></i> Tape Balap Mas Boy
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Link Cepat -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="mb-3">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none"><i class="fas fa-home me-2"></i>Beranda</a></li>
                        <li class="mb-2"><a href="about.php" class="text-white text-decoration-none"><i class="fas fa-info-circle me-2"></i>Tentang Kami</a></li>
                        <li class="mb-2"><a href="products.php" class="text-white text-decoration-none"><i class="fas fa-box me-2"></i>Produk</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-white text-decoration-none"><i class="fas fa-envelope me-2"></i>Kontak</a></li>
                        <li class="mb-2"><a href="products.php#order" class="text-white text-decoration-none"><i class="fas fa-shopping-cart me-2"></i>Pesan Online</a></li>
                    </ul>
                </div>
                
                <!-- Kontak Kami -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <div class="d-flex">
                                <i class="fas fa-map-marker-alt mt-1 me-3"></i>
                                <span>Baleturi, Kec. Prambon, Kabupaten Nganjuk, Jawa Timur 64484</span>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone me-3"></i>
                                <span>+62 823-3123-4600</span>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope me-3"></i>
                                <span>tapebalapmasboy@gmail.com</span>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex">
                                <i class="fas fa-clock mt-1 me-3"></i>
                                <span>Buka Setiap Hari:<br>08:00 - 17:00 WIB</span>
                            </div>
                        </li>
                    </ul>
                </div>
                
                <!-- WhatsApp Order -->
                <div class="col-lg-3 col-md-6">
                    <div class="whatsapp-order">
                        <i class="fab fa-whatsapp mb-3"></i>
                        <h5>Pesan via WhatsApp</h5>
                        <p>Klik tombol untuk pesan langsung</p>
                        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
                           target="_blank" class="btn btn-light btn-sm">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp Order
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <!-- Copyright -->
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Tape Balap Mas Boyyy. Hak Cipta Dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Dibuat dengan <i class="fas fa-heart text-danger"></i> untuk UMKM Indonesia</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
           target="_blank" class="whatsapp-btn" aria-label="Pesan via WhatsApp">
            <i class="fab fa-whatsapp"></i>
            <span class="whatsapp-text">Pesan via WhatsApp</span>
        </a>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" aria-label="Kembali ke atas">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Halaman Tentang Kami Tape Balap Mas Boyyy siap!');
            
            // Back to top button functionality
            const backToTopBtn = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.style.display = 'flex';
                } else {
                    backToTopBtn.style.display = 'none';
                }
            });
            
            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // WhatsApp button hover effect for desktop
            const whatsappBtn = document.querySelector('.whatsapp-btn');
            if (window.innerWidth >= 768) {
                whatsappBtn.addEventListener('mouseenter', function() {
                    this.querySelector('.whatsapp-text').style.opacity = '1';
                });
                
                whatsappBtn.addEventListener('mouseleave', function() {
                    this.querySelector('.whatsapp-text').style.opacity = '0';
                });
            }
            
            // Smooth scroll untuk anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    
                    // Skip if it's just '#'
                    if (href === '#') return;
                    
                    // Check if target exists
                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        e.preventDefault();
                        
                        // Close mobile menu if open
                        const navbarCollapse = document.querySelector('.navbar-collapse');
                        if (navbarCollapse.classList.contains('show')) {
                            const navbarToggler = document.querySelector('.navbar-toggler');
                            if (navbarToggler) {
                                navbarToggler.click();
                            }
                        }
                        
                        // Calculate offset for fixed navbar
                        const navbarHeight = document.querySelector('.navbar').offsetHeight;
                        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                        const offsetPosition = targetPosition - navbarHeight;
                        
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Touch-friendly interactions for mobile
            if (window.innerWidth < 768) {
                // Add touch effects for team members
                const teamMembers = document.querySelectorAll('.team-member');
                teamMembers.forEach(member => {
                    member.addEventListener('touchstart', function() {
                        this.style.transform = 'scale(0.98)';
                    });
                    
                    member.addEventListener('touchend', function() {
                        this.style.transform = 'scale(1)';
                    });
                });
                
                // Add touch effects for cards
                const cards = document.querySelectorAll('.vision-card, .mission-card');
                cards.forEach(card => {
                    card.addEventListener('touchstart', function() {
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = '0 8px 20px rgba(0,0,0,0.12)';
                    });
                    
                    card.addEventListener('touchend', function() {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.08)';
                    });
                });
            }
            
            // Animasi untuk social media icons
            const socialIcons