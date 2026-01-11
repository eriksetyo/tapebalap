<?php
// kontak.php - Halaman Kontak Sederhana
$page_title = "Kontak";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Tape Balap Mas Boyyy</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Simple Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            padding-top: 70px;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 100%);
        }
        
        .navbar-brand {
            color: #ff6b35 !important;
            font-weight: 700;
        }
        
        .page-header {
            background: linear-gradient(135deg, #ff6b35 0%, #e55a2b 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
        }
        
        .contact-icon {
            width: 50px;
            height: 50px;
            background: #ff6b35;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        
        .contact-card h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .contact-card p {
            color: #666;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .contact-card a {
            color: #ff6b35;
            text-decoration: none;
        }
        
        .contact-card a:hover {
            text-decoration: underline;
        }
        
        .map-container {
            border-radius: 10px;
            overflow: hidden;
            margin: 30px 0;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            height: 400px;
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
        
        .hours-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .hours-box h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .hour-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .hour-item:last-child {
            border-bottom: none;
        }
        
        .open-badge {
            background: #4caf50;
            color: white;
            padding: 2px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .btn-whatsapp {
            background: #25D366;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background 0.3s;
        }
        
        .btn-whatsapp:hover {
            background: #128C7E;
            color: white;
        }
        
        .btn-whatsapp i {
            margin-right: 8px;
            font-size: 1.2rem;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            margin-top: 50px;
            padding: 30px 0;
        }
        
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .whatsapp-float a {
            background: #25D366;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(37, 211, 102, 0.3);
            font-size: 1.5rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-header {
                padding: 40px 0;
            }
            
            .map-container {
                height: 300px;
            }
            
            .hour-item {
                flex-direction: column;
            }
            
            .hour-item span:last-child {
                margin-top: 5px;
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning ms-2" href="products.php#order">Pesan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="mb-3">Hubungi Kami</h1>
            <p class="lead">Butuh bantuan? Hubungi kami melalui berbagai cara di bawah ini</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Contact Information -->
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Alamat Kami</h4>
                    <p>
                        <strong>Tape Balap Mas Boyyy</strong><br>
                        Baleturi, Kec. Prambon<br>
                        Kabupaten Nganjuk<br>
                        Jawa Timur 64484
                    </p>
                    <p class="mt-3">
                        <i class="fas fa-compass me-2"></i>
                        <small>Koordinat: -7.7142257, 111.9985246</small>
                    </p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h4>Telepon & WhatsApp</h4>
                    <p>
                        <i class="fas fa-phone me-2"></i>
                        <a href="tel:+6282331234600">+62 823-3123-4600</a>
                    </p>
                    <p>
                        <i class="fab fa-whatsapp me-2"></i>
                        <a href="https://wa.me/6282331234600" target="_blank">Chat via WhatsApp</a>
                    </p>
                    <div class="mt-3">
                        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
                           target="_blank" class="btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email & Media Sosial</h4>
                    <p>
                        <i class="fas fa-envelope me-2"></i>
                        <a href="mailto:tapebalapmasboy@gmail.com">tapebalapmasboy@gmail.com</a>
                    </p>
                    <p>
                        <i class="fab fa-instagram me-2"></i>
                        <a href="https://instagram.com/tape_balapmasboyyyy" target="_blank">@tape_balapmasboyyyy</a>
                    </p>
                    <p>
                        <i class="fab fa-facebook me-2"></i>
                        <a href="https://facebook.com/tapebalapmasboy" target="_blank">Tape Balap Mas Boy</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-4">Lokasi Kami di Peta</h3>
                <div class="map-container">
                    <!-- Embed Google Maps dengan koordinat yang benar -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d3955.146047945527!2d111.9985246!3d-7.7142257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1645555555555!5m2!1sid!2sid" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="text-center mt-3">
                    <a href="https://maps.google.com/?q=-7.7142257,111.9985246" 
                       target="_blank" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-external-link-alt me-2"></i>Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- Business Hours -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="hours-box">
                    <h3><i class="fas fa-clock me-2 text-primary"></i>Jam Operasional</h3>
                    
                    <div class="hour-item">
                        <span>Senin - Jumat</span>
                        <span>08:00 - 17:00 WIB <span class="open-badge">Buka</span></span>
                    </div>
                    
                    <div class="hour-item">
                        <span>Sabtu</span>
                        <span>08:00 - 17:00 WIB <span class="open-badge">Buka</span></span>
                    </div>
                    
                    <div class="hour-item">
                        <span>Minggu</span>
                        <span>08:00 - 17:00 WIB <span class="open-badge">Buka</span></span>
                    </div>
                    
                    <div class="hour-item">
                        <span>Hari Libur</span>
                        <span>09:00 - 17:00 WIB <span class="open-badge">Buka</span></span>
                    </div>
                    
                    <div class="alert alert-info mt-4 mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Catatan:</strong> Untuk pemesanan besar, hubungi 2-3 hari sebelumnya.
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h4>Informasi Penting</h4>
                    <p><strong>Estimasi Pengiriman:</strong><br>
                    • Dalam kota: 2-3 jam<br>
                    • Luar kota: 2-3 hari<br>
                    Tergantung Persediaan</p>
                    
                    <p><strong>Metode Pembayaran:</strong><br>
                    • Transfer Bank (BCA, Bank Jatim, dan Seabank)<br>
                    • COD (Cash on Delivery)</p>
                    
                    <p><strong>Garansi:</strong><br>
                    • Garansi kualitas produk<br>
                    • Garansi pengiriman tepat waktu</p>
                    
                    <p><strong>Area Layanan:</strong><br>
                    • Nganjuk & Sekitarnya<br>
                    • Pengiriman seluruh Jawa Timur<br>
                    • Pengiriman seluruh Indonesia</p>
                </div>
            </div>
        </div>

        <!-- Quick Contact -->
        <div class="row">
            <div class="col-12">
                <div class="contact-card text-center">
                    <h3 class="mb-4">Butuh Bantuan Cepat?</h3>
                    <p class="mb-4">Hubungi kami sekarang melalui WhatsApp untuk respon tercepat</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20ada%20pertanyaan%20tentang%20produk" 
                           target="_blank" class="btn btn-success btn-lg">
                           <i class="fab fa-whatsapp me-2"></i> Tanya Produk
                        </a>
                        
                        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
                           target="_blank" class="btn btn-warning btn-lg">
                           <i class="fas fa-shopping-cart me-2"></i> Pesan Langsung
                        </a>
                        
                        <a href="tel:+6282331234600" class="btn btn-primary btn-lg">
                           <i class="fas fa-phone me-2"></i> Telepon Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3"><i class="fas fa-utensils me-2"></i>Tape Balap Mas Boyyy</h5>
                    <p>Menjual tape berkualitas dengan cita rasa autentik yang khas. Komitmen kami adalah memberikan yang terbaik untuk pelanggan.</p>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-3">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="products.php" class="text-white text-decoration-none">Produk</a></li>
                        <li class="mb-2"><a href="kontak.php" class="text-white text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-3">Kontak</h5>
                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>Baleturi, Prambon, Nganjuk
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-phone me-2"></i>+62 823-3123-4600
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-2"></i>tapebalapmasboy@gmail.com
                    </p>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p class="mb-0">© 2025 Tape Balap Mas Boyyy. Hak Cipta Dilindungi.</p>
                <small>Dibuat dengan ❤️ untuk UMKM Indonesia</small>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float -->
    <div class="whatsapp-float">
        <a href="https://wa.me/6282331234600?text=Halo%20Tape%20Balap%20Mas%20Boyyy,%20saya%20mau%20pesan%20tape" 
           target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simple script for WhatsApp button
        document.addEventListener('DOMContentLoaded', function() {
            // Auto year in footer
            const yearSpan = document.getElementById('currentYear');
            if (yearSpan) {
                yearSpan.textContent = new Date().getFullYear();
            }
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId !== '#') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 70,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
            
            // Show coordinates on map hover
            const mapContainer = document.querySelector('.map-container');
            if (mapContainer) {
                mapContainer.addEventListener('mouseenter', function() {
                    const coordsInfo = document.createElement('div');
                    coordsInfo.className = 'map-coords-info';
                    coordsInfo.style.position = 'absolute';
                    coordsInfo.style.bottom = '10px';
                    coordsInfo.style.left = '10px';
                    coordsInfo.style.background = 'rgba(0,0,0,0.7)';
                    coordsInfo.style.color = 'white';
                    coordsInfo.style.padding = '5px 10px';
                    coordsInfo.style.borderRadius = '5px';
                    coordsInfo.style.fontSize = '12px';
                    coordsInfo.textContent = 'Koordinat: -7.7142257, 111.9985246';
                    this.appendChild(coordsInfo);
                });
                
                mapContainer.addEventListener('mouseleave', function() {
                    const coordsInfo = this.querySelector('.map-coords-info');
                    if (coordsInfo) {
                        this.removeChild(coordsInfo);
                    }
                });
            }
        });
    </script>
</body>
</html>