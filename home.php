<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Toko Cake Manis</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fdf6f9;
        }

        header {
            background-color: #fff5f8;
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        header h1 {
            color: #cc3366;
            margin-bottom: 1rem;
        }

        header p {
            font-size: 1.1rem;
        }

        /* Main Content Styles */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .section {
            margin-bottom: 3rem;
        }

        .section-title {
            text-align: center;
            color: #cc3366;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        /* Featured Products */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #ff9999, #cc3366);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            color: #cc3366;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .product-price {
            color: #666;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .btn {
            background-color: #cc3366;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #ff9999;
        }

        /* About Section */
        .about-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .about-content p {
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .service-item {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .service-icon {
            font-size: 3rem;
            color: #cc3366;
            margin-bottom: 1rem;
        }

        /* Testimonials */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .testimonial {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1rem;
        }

        .testimonial-author {
            color: #cc3366;
            font-weight: bold;
        }

        /* Call to Action */
        .cta-section {
            background: linear-gradient(135deg, #ff9999, #cc3366);
            color: white;
            text-align: center;
            padding: 4rem 2rem;
            border-radius: 15px;
        }

        .cta-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-btn {
            background: white;
            color: #cc3366;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .cta-btn:hover {
            background: #fff5f8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.5rem;
            }
            
            .products-grid,
            .services-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <?php include "navbar.php"; ?>

    <header class="header" id="home">
        <h1>Selamat Datang di Toko Cake Manis</h1>
        <p>Kue enak dengan harga terjangkau untuk semua acara spesial Anda</p>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Featured Products Section -->
        <section class="section">
            <h2 class="section-title">Produk Unggulan Kami</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">🎂</div>
                    <div class="product-info">
                        <h3 class="product-name">Kue Ulang Tahun Spesial</h3>
                        <p class="product-price">Rp 250.000</p>
                        <a href="#" class="btn">Pesan Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">🧁</div>
                    <div class="product-info">
                        <h3 class="product-name">Cupcake Premium</h3>
                        <p class="product-price">Rp 35.000 / pcs</p>
                        <a href="#" class="btn">Pesan Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">🍰</div>
                    <div class="product-info">
                        <h3 class="product-name">Red Velvet Cake</h3>
                        <p class="product-price">Rp 180.000</p>
                        <a href="#" class="btn">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="section">
            <h2 class="section-title">Tentang Toko Cake Manis</h2>
            <div class="about-content">
                <p>Sejak 2010, Toko Cake Manis telah menjadi pilihan utama untuk kue-kue lezat dan berkualitas. Kami menggunakan bahan-bahan terbaik dan selalu menjaga cita rasa yang konsisten.</p>
                <p>Setiap kue dibuat dengan penuh cinta dan perhatian terhadap detail, menjadikan setiap gigitan pengalaman yang tak terlupakan.</p>
            </div>
        </section>

        <!-- Services Section -->
        <section class="section">
            <h2 class="section-title">Layanan Kami</h2>
            <div class="services-grid">
                <div class="service-item">
                    <div class="service-icon">🎨</div>
                    <h3>Custom Design</h3>
                    <p>Kue sesuai dengan tema dan keinginan Anda</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">🚚</div>
                    <h3>Gratis Pengiriman</h3>
                    <p>Area tertentu dengan pembelian minimal</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">⏰</div>
                    <h3>Pre-Order</h3>
                    <p>Pesan hingga 7 hari sebelumnya</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">🎉</div>
                    <h3>Katering Acara</h3>
                    <p>Paket lengkap untuk acara spesial</p>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="section">
            <h2 class="section-title">Testimoni Pelanggan</h2>
            <div class="testimonials-grid">
                <div class="testimonial">
                    <p class="testimonial-text">"Kue ulang tahun untuk anak saya sangat cantik dan enak! Semua tamu memuji."</p>
                    <p class="testimonial-author">- Ibu Sari, Jakarta</p>
                </div>
                <div class="testimonial">
                    <p class="testimonial-text">"Pelayanan sangat ramah dan kue selalu fresh. Sudah langganan 3 tahun!"</p>
                    <p class="testimonial-author">- Bapak Budi, Bandung</p>
                </div>
                <div class="testimonial">
                    <p class="testimonial-text">"Custom cake untuk pernikahan saya sempurna! Desain persis seperti yang saya mau."</p>
                    <p class="testimonial-author">- Dian, Surabaya</p>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="section">
            <div class="cta-section">
                <h2 class="cta-title">Siap Memesan Kue Spesial Anda?</h2>
                <p>Hubungi kami sekarang untuk konsultasi gratis dan dapatkan penawaran terbaik!</p>
                <a href="kontak.php" class="btn cta-btn">Hubungi Kami</a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include "footer.php"; ?>

</body>
</html>