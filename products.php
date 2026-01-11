<?php
// products.php - Halaman Produk dan Order Responsif
$page_title = "Produk";

// Simulasi data dari database
$products = [
    ['id' => 1, 'name' => 'Tape Singkong Besar 500gr', 'price' => 25000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami, dengan potongan besar dan berat 500gr', 'category' => 'Tape Singkong', 'stock' => 178],
    ['id' => 2, 'name' => 'Tape Singkong Kecil 500gr', 'price' => 25000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami, dengan potongan kecil dan berat 500gr', 'category' => 'Tape Singkong', 'stock' => 159],
    ['id' => 3, 'name' => 'Paket Komplit Family small', 'price' => 100000, 'desc' => 'Paket Tape singkong bisa dinikmati bersama teman sebaya dengan citrasa sensasional', 'category' => 'Paket', 'stock' => 146],
    ['id' => 4, 'name' => 'Tape Singkong Kecil 800gr', 'price' => 30000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami, dengan potongan kecil dan berat 800gr', 'category' => 'Tape Singkong', 'stock' => 167],
    ['id' => 5, 'name' => 'Tape Singkong Besar 800gr', 'price' => 30000, 'desc' => 'Tape singkong khas dengan rasa manis asam alami, dengan potongan besar dan berat 800gr', 'category' => 'Tape Singkong', 'stock' => 175],
    ['id' => 6, 'name' => 'Paket Komplit Family big', 'price' => 120000, 'desc' => 'Paket Tape Singkong bisa dinikmati bersama keluarga besar dengan citarasa sensasional', 'category' => 'Paket', 'stock' => 135]
];

// Proses order jika form disubmit
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $produk_id = $_POST['produk_id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? 1;
    
    // Validasi sederhana
    if (!empty($nama) && !empty($telepon) && !empty($alamat)) {
        // Simpan ke "database" (file txt untuk demo)
        $order_data = [
            'tanggal' => date('Y-m-d H:i:s'),
            'nama' => $nama,
            'email' => $email,
            'telepon' => $telepon,
            'alamat' => $alamat,
            'produk_id' => $produk_id,
            'jumlah' => $jumlah,
            'produk' => $products[$produk_id-1]['name'] ?? 'Unknown',
            'total' => ($products[$produk_id-1]['price'] ?? 0) * $jumlah
        ];
        
        file_put_contents('orders.txt', json_encode($order_data) . PHP_EOL, FILE_APPEND);
        
        $message = 'Pesanan berhasil dikirim! Kami akan menghubungi Anda dalam 1x24 jam.';
        $message_type = 'success';
    } else {
        $message = 'Harap isi semua field yang wajib diisi!';
        $message_type = 'danger';
    }
}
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
        
        @media (min-width: 768px) {
            .page-header {
                padding: 60px 20px;
                padding-top: 120px;
                margin-bottom: 3rem;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }
        }
        
        @media (min-width: 992px) {
            .page-header h1 {
                font-size: 3rem;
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
        
        h1, h2 {
            font-weight: 700;
            color: #333;
        }
        
        h1 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }
        
        h2 {
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
        }
        
        @media (min-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }
            
            h2 {
                font-size: 2rem;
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
        
        .badge-category {
            font-size: 0.7rem;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            margin-bottom: 0.75rem;
            display: inline-block;
        }
        
        .product-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #333;
            line-height: 1.4;
        }
        
        .product-card p {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 1rem;
            min-height: 60px;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ff6b35 !important;
            margin-bottom: 0;
        }
        
        .stock-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .product-card .btn {
            padding: 10px 20px;
            font-size: 0.9rem;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
        }
        
        @media (min-width: 768px) {
            .product-card .card-body {
                padding: 1.75rem;
            }
            
            .product-card h5 {
                font-size: 1.15rem;
                min-height: 66px;
            }
            
            .product-card p {
                font-size: 0.95rem;
                min-height: 70px;
            }
            
            .product-price {
                font-size: 1.3rem;
            }
        }
        
        /* ===== ORDER FORM RESPONSIVE ===== */
        .order-form {
            background-color: #fff8f5;
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .order-form h2 {
            text-align: center;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #ff6b35;
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 53, 0.25);
        }
        
        .form-check-input:checked {
            background-color: #ff6b35;
            border-color: #ff6b35;
        }
        
        .form-check-label {
            font-size: 0.9rem;
            color: #555;
        }
        
        .submit-btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            margin-top: 1rem;
        }
        
        @media (min-width: 768px) {
            .order-form {
                padding: 2rem;
            }
            
            .submit-btn {
                width: auto;
                padding: 12px 40px;
            }
        }
        
        /* ===== ALERT STYLES ===== */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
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
            
            footer a:hover {
                padding-left: 0;
            }
        }
        
        /* ===== PRODUCT GRID RESPONSIVE ===== */
        @media (max-width: 767px) {
            .row-cols-2 > .col {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }
        
        @media (max-width: 575px) {
            .row-cols-1 > .col {
                flex: 0 0 100%;
                max-width: 100%;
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
                        <a class="nav-link" href="about.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                    <li class="nav-item d-lg-none mt-2">
                        <a class="btn btn-warning w-100" href="#order">Pesan Sekarang</a>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <a class="btn btn-warning ms-2" href="#order">Pesan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="mb-3">Produk Tape Balap Mas Boyyy</h1>
            <p class="lead">Pilih dan Pesan Tape Favorit Anda</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Products Section -->
        <section>
            <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <div class="card-body">
                            <span class="badge bg-primary badge-category"><?php echo $product['category']; ?></span>
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text"><?php echo $product['desc']; ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <h4 class="product-price mb-0">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h4>
                                <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?> stock-badge">
                                    <?php echo $product['stock'] > 0 ? 'Stok: ' . $product['stock'] : 'Habis'; ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0 pt-0">
                            <button type="button" class="btn btn-primary" 
                                    onclick="selectProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">
                                Tape Balap Mas Boyyy
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Order Form -->
        <section id="order" class="order-form">
            <h2 class="text-center mb-4">Form Pemesanan</h2>
            
            <form method="POST" action="" id="orderForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" id="nama" name="nama" required 
                               placeholder="Masukkan nama lengkap Anda">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label">Nomor Telepon *</label>
                        <input type="tel" class="form-control" id="telepon" name="telepon" required 
                               placeholder="Contoh: 081234567890">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="contoh@email.com">
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap *</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required 
                              placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="produk_id" class="form-label">Pilih Produk *</label>
                        <select class="form-select" id="produk_id" name="produk_id" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($products as $product): ?>
                            <option value="<?php echo $product['id']; ?>" data-price="<?php echo $product['price']; ?>">
                                <?php echo $product['name']; ?> - Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">Jumlah *</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" value="1" required>
                        <div class="mt-2">
                            <small class="text-muted">Total: <span id="totalHarga">Rp 0</span></small>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            Saya setuju dengan syarat dan ketentuan yang berlaku
                        </label>
                    </div>
                </div>
                
                <div class="text-center">
                    <button type="submit" name="submit_order" class="btn btn-primary submit-btn">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesanan
                    </button>
                </div>
            </form>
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
                        <li class="mb-2"><a href="#order" class="text-white text-decoration-none"><i class="fas fa-shopping-cart me-2"></i>Pesan Online</a></li>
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