<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OutdoorRent | Outdoor Equipment Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #234b35;
            --secondary: #789477;
            --dark: #17251c;
            --light: #f7f8f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        a {
            text-decoration: none;
        }

        /* HERO */

        .hero {
            min-height: 100vh;
            position: relative;
            background:
                linear-gradient(rgba(0, 0, 0, .25), rgba(0, 0, 0, .45)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=2000') center/cover no-repeat;
            color: white;
        }

        /* NAVBAR */

        .hero-navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 30px 0;
            z-index: 10;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
        }

        .brand span {
            color: #c2d5bd;
        }

        .nav-pill {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50px;
            background: rgba(255,255,255,.13);
            backdrop-filter: blur(15px);
        }

        .nav-pill a {
            color: white;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 30px;
            transition: .3s;
        }

        .nav-pill a:hover {
            background: rgba(255,255,255,.2);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(255,255,255,.2);
            color: white;
            transition: .3s;
        }

        .nav-icon:hover {
            background: white;
            color: var(--primary);
        }

        /* HERO CONTENT */

        .hero-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 150px 20px 100px;
        }

        .hero-content h1 {
            max-width: 800px;
            font-size: clamp(40px, 5.5vw, 68px);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -2px;
            margin-bottom: 20px;
            color: white;
        }

        .hero-content p {
            max-width: 530px;
            font-size: 15px;
            line-height: 1.8;
            color: rgba(255,255,255,.9);
            margin-bottom: 25px;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #111;
            color: white;
            padding: 13px 25px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .hero-button:hover {
            background: white;
            color: #111;
            transform: translateY(-3px);
        }

        /* HERO BOTTOM */

        .hero-bottom-left {
            position: absolute;
            bottom: 40px;
            left: 6%;
            color: white;
        }

        .hero-bottom-left i {
            font-size: 20px;
            margin-right: 8px;
        }

        .hero-bottom-left p {
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .hero-bottom-right {
            position: absolute;
            bottom: 45px;
            right: 7%;
        }

        .know-more {
            color: white;
            border: 1px solid rgba(255,255,255,.7);
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 12px;
            transition: .3s;
        }

        .know-more:hover {
            background: white;
            color: #222;
        }

        /* SOCIAL */

        .social-links {
            position: absolute;
            right: 5%;
            top: 50%;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .social-links a {
            color: white;
            font-size: 19px;
        }

        /* SECTION */

        .section {
            padding: 90px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading span {
            color: var(--secondary);
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 36px;
            font-weight: 800;
            margin-top: 12px;
            letter-spacing: -1px;
        }

        .section-heading p {
            color: #777;
            font-size: 14px;
            margin-top: 12px;
        }

        /* CATEGORY */

        .category-card {
            position: relative;
            height: 280px;
            border-radius: 14px;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: end;
            padding: 25px;
            color: white;
            transition: .3s;
        }

        .category-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(transparent, rgba(0,0,0,.75));
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-card h4 {
            position: relative;
            z-index: 1;
            font-size: 22px;
            font-weight: 700;
        }

        /* SERVICE */

        .service-section {
            background: #eef2ec;
        }

        .service-card {
            padding: 30px;
            background: white;
            border-radius: 12px;
            height: 100%;
        }

        .service-card i {
            font-size: 30px;
            color: var(--primary);
        }

        .service-card h5 {
            color: var(--primary);
            font-weight: 700;
            margin-top: 20px;
        }

        .service-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* STEPS */

        .step-number {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .step-card h5 {
            color: var(--primary);
            font-weight: 700;
            font-size: 16px;
        }

        .step-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
        }

        /* CTA */

        .cta-box {
            background: var(--primary);
            color: white;
            border-radius: 18px;
            padding: 65px 25px;
            text-align: center;
        }

        .cta-box h2 {
            font-weight: 800;
            font-size: 34px;
        }

        .cta-box p {
            color: #d9e3da;
            font-size: 14px;
            margin: 15px 0 25px;
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: var(--primary);
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 13px;
        }

        .cta-button:hover {
            background: #e9eee8;
            color: var(--primary);
        }

        /* FOOTER */

        footer {
            background: #14251a;
            color: white;
            padding: 55px 0 20px;
        }

        footer h4 {
            font-weight: 800;
        }

        footer p,
        footer a {
            color: #bdc9bf;
            font-size: 13px;
            line-height: 1.9;
        }

        footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #34483a;
            padding-top: 20px;
            margin-top: 35px;
            text-align: center;
            color: #aab9ad;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 991px) {
            .hero-navbar {
                padding: 20px 0;
            }

            .nav-pill {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
                border-radius: 15px;
            }

            .nav-actions {
                display: none;
            }

            .social-links {
                display: none;
            }
        }

        @media(max-width: 576px) {
            .hero-content h1 {
                font-size: 40px;
            }

            .hero-content p {
                font-size: 13px;
            }

            .hero-bottom-left {
                left: 20px;
                bottom: 25px;
            }

            .hero-bottom-right {
                right: 20px;
                bottom: 30px;
            }

            .section {
                padding: 65px 0;
            }

            .section-heading h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- HERO DAN NAVBAR -->
    <section class="hero" id="beranda">

        <header class="hero-navbar">
            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-3 col-12 text-center text-lg-start">
                        <a href="{{ route('home') }}" class="brand">
                            <i class="bi bi-mountains"></i>
                            OutdoorRent<span>.</span>
                        </a>
                    </div>

                    <div class="col-lg-6 d-flex justify-content-center">

                        <nav class="nav-pill">
                            <a href="{{ route('home') }}">Beranda</a>
                            <a href="{{ route('alat.index') }}">Katalog</a>
                            <a href="#keunggulan">Service</a>
                            <a href="#cara-penyewaan">Cara Sewa</a>
                            <a href="#kontak">Contact</a>
                        </nav>

                    </div>

                    <div class="col-lg-3 d-flex justify-content-end">
                        <div class="nav-actions">
                            <a href="{{ route('alat.index') }}" class="nav-icon" title="Katalog">
                                <i class="bi bi-search"></i>
                            </a>

                            <a href="{{ route('alat.index') }}" class="nav-icon" title="Lihat peralatan">
                                <i class="bi bi-bag"></i>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </header>

        <div class="hero-content">

            <h1>
                Equip Yourself with the Best Outdoor Gear.
            </h1>

            <p>
                Temukan berbagai perlengkapan camping dan petualangan outdoor.
                Dari tenda hingga perlengkapan pendukung, semuanya tersedia
                untuk menemani perjalananmu.
            </p>

            <a href="{{ route('alat.index') }}" class="hero-button">
                Get Started <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="social-links">
            <a href="#kontak"><i class="bi bi-facebook"></i></a>
            <a href="#kontak"><i class="bi bi-twitter-x"></i></a>
            <a href="#kontak"><i class="bi bi-instagram"></i></a>
        </div>

        <div class="hero-bottom-left">
            <div>
                <i class="bi bi-compass"></i>
                <i class="bi bi-backpack"></i>
                <i class="bi bi-tree"></i>
            </div>

            <p>
                Your Outdoor Partner<br>
                Ready for Every Adventure
            </p>
        </div>

        <div class="hero-bottom-right">
            <a href="#tentang" class="know-more">
                Know More
            </a>
        </div>

    </section>


    <!-- KATEGORI -->
    <section class="section" id="kategori">

        <div class="container">

            <div class="section-heading">
                <span>Our Collection</span>
                <h2>Explore Outdoor Activities</h2>
                <p>Temukan perlengkapan untuk berbagai aktivitas petualanganmu.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}"
                        class="category-card"
                        style="background-image: url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800');">
                        <h4>Camping</h4>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}"
                        class="category-card"
                        style="background-image: url('https://images.unsplash.com/photo-1551632811-561732d1e306?w=800');">
                        <h4>Hiking</h4>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}"
                        class="category-card"
                        style="background-image: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=800');">
                        <h4>Adventure</h4>
                    </a>
                </div>

            </div>

        </div>

    </section>


    <!-- KEUNGGULAN -->
    <section class="section service-section" id="keunggulan">

        <div class="container">

            <div class="section-heading">
                <span>Why OutdoorRent</span>
                <h2>Make Your Adventure Easier</h2>
                <p>Kenyamanan dan kemudahan untuk setiap perjalanan outdoor.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="service-card">
                        <i class="bi bi-shield-check"></i>
                        <h5>Quality Equipment</h5>
                        <p>
                            Peralatan outdoor diperhatikan kondisinya
                            untuk mendukung aktivitas petualanganmu.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <i class="bi bi-wallet2"></i>
                        <h5>Affordable Price</h5>
                        <p>
                            Nikmati berbagai pilihan perlengkapan dengan
                            harga sewa yang terjangkau.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <i class="bi bi-lightning-charge"></i>
                        <h5>Easy Rental</h5>
                        <p>
                            Proses pengajuan penyewaan yang mudah dan
                            praktis melalui website.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- CARA PENYEWAAN -->
    <section class="section" id="cara-penyewaan">

        <div class="container">

            <div class="section-heading">
                <span>Rental Process</span>
                <h2>How to Rent Equipment</h2>
                <p>Empat langkah mudah untuk memulai penyewaan.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">01</div>
                        <h5>Pilih Peralatan</h5>
                        <p>Pilih perlengkapan outdoor sesuai kebutuhanmu.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">02</div>
                        <h5>Isi Data Penyewaan</h5>
                        <p>Masukkan data diri dan tanggal penyewaan.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">03</div>
                        <h5>Konfirmasi</h5>
                        <p>Tunggu pemeriksaan dan konfirmasi penyewaan.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">04</div>
                        <h5>Mulai Petualangan</h5>
                        <p>Gunakan peralatan sesuai jadwal penyewaan.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- TENTANG -->
    <section class="section service-section" id="tentang">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <img
                        src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=1000"
                        alt="Kegiatan camping"
                        class="img-fluid rounded-4">
                </div>

                <div class="col-lg-6">

                    <div class="section-heading text-start mb-3">
                        <span>About OutdoorRent</span>
                        <h2>Every Adventure Starts Here</h2>
                    </div>

                    <p class="text-secondary lh-lg">
                        OutdoorRent merupakan layanan penyewaan peralatan outdoor
                        yang menyediakan berbagai perlengkapan untuk mendukung
                        kegiatan camping, hiking, dan aktivitas alam lainnya.
                    </p>

                    <p class="text-secondary lh-lg">
                        Kami hadir untuk memudahkan siapa saja mendapatkan
                        perlengkapan outdoor tanpa harus membeli peralatan sendiri.
                    </p>

                    <a href="{{ route('alat.index') }}" class="hero-button">
                        Explore Equipment <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="section">

        <div class="container">

            <div class="cta-box">

                <h2>Ready for Your Next Adventure?</h2>

                <p>
                    Temukan perlengkapan outdoor yang kamu butuhkan
                    dan persiapkan perjalananmu bersama OutdoorRent.
                </p>

                <a href="{{ route('alat.index') }}" class="cta-button">
                    Explore Equipment <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer id="kontak">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5">

                    <h4>
                        <i class="bi bi-mountains"></i>
                        OutdoorRent.
                    </h4>

                    <p class="mt-3">
                        Your trusted partner for outdoor equipment rental.
                        Temukan perlengkapan terbaik untuk setiap petualangan.
                    </p>

                </div>

                <div class="col-lg-3">

                    <h6 class="fw-bold mb-3">Quick Links</h6>

                    <p><a href="{{ route('home') }}">Beranda</a></p>
                    <p><a href="{{ route('alat.index') }}">Katalog</a></p>
                    <p><a href="#keunggulan">Keunggulan</a></p>
                    <p><a href="#cara-penyewaan">Cara Penyewaan</a></p>

                </div>

                <div class="col-lg-4">

                    <h6 class="fw-bold mb-3">Informasi</h6>

                    <p><i class="bi bi-compass me-2"></i> Outdoor Equipment Rental</p>
                    <p><i class="bi bi-globe me-2"></i> OutdoorRent</p>

                </div>

            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} OutdoorRent. All Rights Reserved.
            </div>

        </div>

    </footer>

</body>

</html>