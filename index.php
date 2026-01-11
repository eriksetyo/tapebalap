<?php
// index.php - Halaman Utama Responsif
$page_title = "Beranda";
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
        
        /* ===== HERO SECTION RESPONSIVE ===== */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1578985545060-2fca08946bfc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: scroll;
            color: white;
            padding: 40px 15px;
            text-align: center;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -56px;
            padding-top: 100px;
        }
        
        .hero-section h1 {
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-section .lead {
            font-size: 1rem;
            margin-bottom: 25px;
            opacity: 0.95;
            line-height: 1.5;
        }
        
        .hero-section .btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        @media (min-width: 768px) {
            .hero-section {
                padding: 60px 20px;
                min-height: 80vh;
                padding-top: 120px;
            }
            
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-section .lead {
                font-size: 1.2rem;
            }
        }
        
        @media (min-width: 992px) {
            .hero-section h1 {
                font-size: 3rem;
            }
            
            .hero-section .lead {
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
        
        .py-5 {
            padding-top: 2.5rem !important;
            padding-bottom: 2.5rem !important;
        }
        
        @media (min-width: 768px) {
            .py-5 {
                padding-top: 3.5rem !important;
                padding-bottom: 3.5rem !important;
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
        
        /* ===== ABOUT SECTION RESPONSIVE ===== */
        .about-section img {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .about-section img {
                margin-bottom: 0;
            }
        }
        
        /* ===== PRODUCT CARDS RESPONSIVE ===== */
        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(255, 107, 53, 0.15);
        }
        
        .product-card .card-body {
            padding: 1.5rem;
        }
        
        .feature-icon {
            color: #ff6b35;
            margin-bottom: 1rem;
        }
        
        .product-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #333;
        }
        
        .product-card p {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        
        .product-card .text-primary {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ff6b35 !important;
        }
        
        .product-card .btn {
            padding: 10px 20px;
            font-size: 0.9rem;
            border-radius: 8px;
        }
        
        @media (min-width: 768px) {
            .product-card .card-body {
                padding: 2rem;
            }
            
            .product-card h5 {
                font-size: 1.2rem;
            }
            
            .product-card p {
                font-size: 1rem;
            }
        }
        
        /* ===== WHY CHOOSE US RESPONSIVE ===== */
        .why-choose-us {
            background-color: #fff8f5;
            border-radius: 15px;
            padding: 2rem 1rem;
        }
        
        .why-choose-us h2 {
            text-align: center;
        }
        
        .feature-box {
            text-align: center;
            padding: 1.5rem 1rem;
            margin-bottom: 1rem;
        }
        
        .feature-box i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #ff6b35;
        }
        
        .feature-box h5 {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
        }
        
        @media (min-width: 768px) {
            .why-choose-us {
                padding: 3rem 2rem;
            }
            
            .feature-box {
                padding: 2rem 1rem;
            }
            
            .feature-box i {
                font-size: 2.5rem;
            }
            
            .feature-box h5 {
                font-size: 1.1rem;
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
        
        /* ===== FOOTER RESPONSIVE ===== */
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
        
        /* ===== UTILITY CLASSES ===== */
        .text-justify {
            text-align: justify;
        }
        
        .img-fluid {
            max-width: 100%;
            height: auto;
        }
        
        /* ===== LOADING ANIMATION ===== */
        .loading {
            display: none;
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
            .product-card:hover {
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
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang</a>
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

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="mb-3">TAPE BALAP MAS BOYYY</h1>
            <p class="lead mb-4">Camilan Tradisional Citarasa Sensasional</p>
            <a href="products.php" class="btn btn-primary btn-lg">Lihat Produk Kami</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- About Section -->
        <section class="mb-5 about-section">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1">
                    <h2 class="mb-3">Selamat Datang di Tape Balap Mas Boyyy</h2>
                    <p class="lead mb-3">Selamat datang di Tape Balap Mas Boyyy, tempat di mana tape singkong diolah dengan penuh ketelatenan dan kecintaan terhadap cita rasa tradisional. Kami mengucapkan terima kasih atas kunjungan dan kepercayaan Anda. Setiap produk kami dibuat dari singkong pilihan melalui proses fermentasi yang terjaga kebersihan dan kualitasnya, sehingga menghasilkan rasa manis alami, lembut, dan konsisten di setiap sajian.</p>
                    <p class="mb-4">Bagi kami, kepuasan Anda adalah kebanggaan sekaligus semangat untuk terus berkembang. Kami berharap Tape Balap Mas Boyyy dapat menemani momen kebersamaan Anda bersama keluarga dan orang terdekat. Jangan ragu untuk bertanya, berbagi saran, dan kembali berkunjung. Selamat menikmati kelezatan tape singkong khas kami.</p>
                    <a href="about.php" class="btn btn-outline-primary">Selengkapnya</a>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0">
                    <img src='img/tape 11.jpg' width='600' height='600'
                         class="img-fluid rounded shadow" alt="Tape Balap Mas Boyyy" loading="lazy">
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="mb-5">
            <h2 class="text-center mb-4">Produk Unggulan</h2>
            <div class="row">
                <?php
                // Simulasi data produk
                $products = [
                    ['name' => 'Tape Singkong 800gr', 'price' => 25000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami dengan berat 800gr'],
                    ['name' => 'Tape Singkong 500gr', 'price' => 30000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami dengan berat 800gr'],
                    ['name' => 'Paket Komplit Family', 'price' => 120000, 'desc' => 'Berisi tape singkong, tape ketan, dan minuman tradisional']
                ];
                
                foreach ($products as $product):
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 product-card">
                        <div class="card-body text-center">
                            <div class="feature-icon">
                                <i class="fas fa-utensils fa-3x"></i>
                            </div>
                            <h5><?php echo $product['name']; ?></h5>
                            <p class="text-justify"><?php echo $product['desc']; ?></p>
                            <h4 class="text-primary mt-3">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h4>
                        </div>
                        <div class="card-footer bg-white border-top-0 pt-0">
                            <a href="products.php#order" class="btn btn-primary w-100">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="why-choose-us">
            <h2 class="mb-4">Mengapa Memilih Kami?</h2>
            <div class="row">
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-award fa-3x mb-3"></i>
                        <h5>Kualitas Terbaik</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-history fa-3x mb-3"></i>
                        <h5>Resep Turun Temurun</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-truck fa-3x mb-3"></i>
                        <h5>Pengiriman Cepat</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-heart fa-3x mb-3"></i>
                        <h5>Ramah Keluarga</h5>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer dengan Social Media -->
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
            console.log('Website Tape Balap Mas Boyyy siap digunakan!');
            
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
            } else {
                // For mobile, show text on touch
                whatsappBtn.addEventListener('touchstart', function() {
                    this.querySelector('.whatsapp-text').style.opacity = '1';
                });
                
                whatsappBtn.addEventListener('touchend', function() {
                    setTimeout(() => {
                        this.querySelector('.whatsapp-text').style.opacity = '0';
                    }, 2000);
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
            
            // Animasi untuk social media icons
            const socialIcons = document.querySelectorAll('.social-icon');
            socialIcons.forEach(icon => {
                icon.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(1.1)';
                });
                
                icon.addEventListener('touchend', function() {
                    this.style.transform = 'scale(1)';
                });
                
                // For desktop hover
                icon.addEventListener