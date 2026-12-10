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
            --muted: #7b887e;
            --border: #e8ece7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 30px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        a {
            text-decoration: none;
        }

        /* =================================
           HERO - TIDAK DIUBAH
        ================================= */

        .hero {
            min-height: 100vh;
            position: relative;
            background:
                linear-gradient(rgba(0, 0, 0, .25), rgba(0, 0, 0, .45)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=2000') center/cover no-repeat;
            color: white;
        }

        /* NAVBAR - TIDAK DIUBAH */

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
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 50px;
            background: rgba(255, 255, 255, .13);
            backdrop-filter: blur(15px);
        }

        .nav-pill a {
            color: white;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 13px;
            border-radius: 30px;
            transition: .3s;
        }

        .nav-pill a:hover {
            background: rgba(255, 255, 255, .2);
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
            background: rgba(255, 255, 255, .2);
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
            max-width: 850px;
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
            color: rgba(255, 255, 255, .9);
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
            border: 1px solid rgba(255, 255, 255, .7);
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

        /* =================================
           GENERAL SECTION
        ================================= */

        .section {
            padding: 95px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-heading span {
            display: inline-block;
            color: var(--secondary);
            background: #eaf1e9;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 9px 16px;
            border-radius: 30px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 36px;
            font-weight: 800;
            margin-top: 16px;
            letter-spacing: -1.2px;
        }

        .section-heading p {
            color: #777;
            font-size: 14px;
            line-height: 1.8;
            max-width: 550px;
            margin: 12px auto 0;
        }

        /* =================================
           CATEGORY - TIDAK DIUBAH
        ================================= */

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
            background: linear-gradient(transparent, rgba(0, 0, 0, .75));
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

        /* =================================
           CARA MENYEWA - UPGRADE
        ================================= */

        #cara-penyewaan {
            background: #fff;
        }

        .rental-step {
            position: relative;
            height: 100%;
            background: white;
            border: 1px solid #e7ece5;
            border-radius: 18px;
            padding: 27px 22px;
            overflow: hidden;
            transition: .3s ease;
        }

        .rental-step::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: var(--primary);
            transition: .3s;
        }

        .rental-step:hover {
            transform: translateY(-7px);
            border-color: #cbdaca;
            box-shadow: 0 15px 35px rgba(35, 75, 53, .09);
        }

        .rental-step:hover::before {
            height: 100%;
        }

        .rental-step-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .rental-step-icon {
            width: 53px;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1e9;
            color: var(--primary);
            border-radius: 15px;
            font-size: 23px;
        }

        .rental-step-number {
            font-size: 31px;
            font-weight: 800;
            color: #e3eae1;
        }

        .rental-step h5 {
            color: var(--primary);
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .rental-step p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .rental-note {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            background: #f2f6f0;
            color: var(--primary);
            border: 1px solid #e2eae0;
            border-radius: 12px;
            padding: 14px 19px;
            font-size: 13px;
            margin-top: 35px;
        }

        /* =================================
           TENTANG KAMI - UPGRADE
        ================================= */

        .about-section {
            background:
                radial-gradient(circle at 5% 10%, rgba(120, 148, 119, .12), transparent 30%),
                #f0f4ee;
            overflow: hidden;
        }

        .about-image-wrapper {
            position: relative;
            padding: 12px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 18px 50px rgba(23, 53, 34, .09);
        }

        .about-image {
            width: 100%;
            height: 510px;
            object-fit: cover;
            border-radius: 18px;
        }

        .about-image-label {
            position: absolute;
            bottom: 28px;
            left: 28px;
            background: rgba(35, 75, 53, .94);
            color: white;
            padding: 18px 23px;
            border-radius: 13px;
            backdrop-filter: blur(10px);
        }

        .about-image-label h5 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .about-image-label p {
            font-size: 12px;
            margin: 0;
            color: #dce8dc;
        }

        .about-content {
            padding-left: 15px;
        }

        .about-subtitle {
            display: inline-block;
            color: var(--secondary);
            background: #e1ebdf;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .about-content h2 {
            color: var(--primary);
            font-size: 37px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -1px;
            margin-bottom: 22px;
        }

        .about-content > p {
            color: #707970;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .about-feature {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 15px;
            background: rgba(255, 255, 255, .75);
            padding: 14px;
            border-radius: 13px;
            border: 1px solid #e5ebe3;
            transition: .3s;
        }

        .about-feature:hover {
            transform: translateX(5px);
            background: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .04);
        }

        .about-feature-icon {
            width: 47px;
            height: 47px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dce8dc;
            color: var(--primary);
            border-radius: 12px;
            font-size: 19px;
        }

        .about-feature h6 {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .about-feature span {
            color: #858b84;
            font-size: 12px;
        }

        .about-content .hero-button {
            margin-top: 25px;
        }

        /* =================================
           LOKASI - UPGRADE
        ================================= */

        .location-section {
            background: #f4f6f2;
        }

        .location-wrapper {
            background: white;
            border-radius: 22px;
            padding: 13px;
            box-shadow: 0 15px 45px rgba(23, 53, 34, .07);
            border: 1px solid #edf0eb;
        }

        .location-info {
            height: 100%;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .location-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eaf1e9;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 9px 14px;
            border-radius: 30px;
            width: fit-content;
            margin-bottom: 20px;
        }

        .location-info h3 {
            color: var(--primary);
            font-size: 30px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .location-description {
            color: #858b84;
            font-size: 13px;
            line-height: 1.9;
            margin-bottom: 20px;
        }

        .location-detail {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 0;
            border-bottom: 1px solid #edf0eb;
        }

        .location-detail:last-of-type {
            border-bottom: none;
        }

        .location-detail i {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1e9;
            color: var(--primary);
            border-radius: 11px;
            font-size: 18px;
        }

        .location-detail h6 {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .location-detail p {
            color: #858b84;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .location-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--primary);
            color: white;
            padding: 14px 21px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
            margin-top: 22px;
            width: fit-content;
        }

        .location-button:hover {
            background: #172f21;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(35, 75, 53, .2);
        }

        .location-map-wrapper {
            position: relative;
            height: 100%;
            min-height: 480px;
            overflow: hidden;
            border-radius: 17px;
        }

        .location-map {
            width: 100%;
            height: 100%;
            min-height: 480px;
            border: 0;
            display: block;
        }

        .location-map-caption {
            position: absolute;
            bottom: 15px;
            left: 15px;
            right: 15px;
            background: rgba(255, 255, 255, .96);
            padding: 13px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .location-map-caption i {
            color: var(--primary);
            font-size: 20px;
        }

        .location-map-caption h6 {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            margin: 0;
        }

        .location-map-caption span {
            color: #858b84;
            font-size: 11px;
        }

        /* =================================
           CTA
        ================================= */

        .cta-section {
            padding: 75px 0;
            background: white;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(120deg, rgba(23, 59, 41, .98), rgba(35, 75, 53, .93)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=1200') center/cover;
            color: white;
            border-radius: 22px;
            padding: 70px 25px;
            text-align: center;
        }

        .cta-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .13);
            color: white;
            border-radius: 16px;
            font-size: 25px;
            margin: 0 auto 20px;
        }

        .cta-box h2 {
            font-weight: 800;
            font-size: 34px;
            letter-spacing: -1px;
        }

        .cta-box p {
            max-width: 520px;
            margin: 15px auto 25px;
            color: #d9e3da;
            font-size: 14px;
            line-height: 1.8;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: white;
            color: var(--primary);
            padding: 13px 25px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
            transition: .3s;
        }

        .cta-button:hover {
            background: #e9eee8;
            color: var(--primary);
            transform: translateY(-3px);
        }

        /* =================================
           FOOTER / KONTAK - UPGRADE
        ================================= */

        footer {
            background:
                radial-gradient(circle at 90% 0%, rgba(120, 148, 119, .15), transparent 30%),
                #14251a;
            color: white;
            padding: 65px 0 22px;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .footer-brand i {
            color: #a9c5a8;
            font-size: 25px;
        }

        .footer-description {
            max-width: 360px;
            color: #bdc9bf;
            font-size: 13px;
            line-height: 1.9;
        }

        .footer-heading {
            color: white;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 13px;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #bdc9bf;
            font-size: 13px;
            transition: .2s;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(4px);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 17px;
        }

        .footer-contact-item > i {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .1);
            color: #c2d5bd;
            border-radius: 10px;
        }

        .footer-contact-item p {
            margin: 0;
            color: #bdc9bf;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-contact-item a {
            color: #bdc9bf;
            transition: .2s;
        }

        .footer-contact-item a:hover {
            color: white;
        }

        .footer-social {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .footer-social a {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: rgba(255, 255, 255, .1);
            border-radius: 10px;
            transition: .3s;
        }

        .footer-social a:hover {
            background: #789477;
            transform: translateY(-4px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .12);
            padding-top: 22px;
            margin-top: 45px;
            text-align: center;
            color: #aab9ad;
            font-size: 12px;
        }

        /* =================================
           RESPONSIVE
        ================================= */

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

            .about-content {
                padding-left: 0;
            }

            .about-content h2 {
                font-size: 32px;
            }

            .about-image {
                height: 400px;
            }

            .location-map-wrapper,
            .location-map {
                min-height: 370px;
            }
        }

        @media(max-width: 576px) {
            .hero-content h1 {
                font-size: 40px;
                letter-spacing: -1px;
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

            .about-content h2 {
                font-size: 29px;
            }

            .about-image {
                height: 300px;
            }

            .about-image-label {
                left: 15px;
                bottom: 15px;
            }

            .location-wrapper {
                padding: 10px;
            }

            .location-info {
                padding: 22px 13px;
            }

            .location-info h3 {
                font-size: 25px;
            }

            .location-map-wrapper,
            .location-map {
                min-height: 300px;
            }

            .cta-box {
                padding: 55px 20px;
            }

            .cta-box h2 {
                font-size: 27px;
            }

            .rental-note {
                align-items: flex-start;
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <!-- =================================
         HERO DAN NAVBAR
         TIDAK DIUBAH
    ================================= -->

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
                            <a href="#tentang">Tentang Kami</a>
                            <a href="#cara-penyewaan">Cara Sewa</a>
                            <a href="#lokasi">Lokasi</a>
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
                Perlengkapan Alat Outdoor Original Terbaik di Indonesia Merdeka.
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


    <!-- =================================
         KATEGORI
         TIDAK DIUBAH
    ================================= -->

    <section class="section" id="kategori">

        <div class="container">

            <div class="section-heading">
                <span>Our Collection</span>
                <h2>Explore Outdoor Activities</h2>
                <p>Temukan perlengkapan untuk berbagai aktivitas petualanganmu.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}" class="category-card"
                        style="background-image: url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800');">
                        <h4>Camping</h4>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}" class="category-card"
                        style="background-image: url('https://assets.pikiran-rakyat.com/crop/0x0%3A0x0/750x500/photo/2021/12/08/3206626479.jpg');">
                        <h4>Hiking</h4>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('alat.index') }}" class="category-card"
                        style="background-image: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800&q=85');">
                        <h4>Adventure</h4>
                    </a>
                </div>

            </div>

        </div>

    </section>


    <!-- =================================
         CARA MENYEWA
    ================================= -->

    <section class="section" id="cara-penyewaan">

        <div class="container">

            <div class="section-heading">
                <h2>Cara Menyewa Peralatan</h2>
                <p>
                    Proses penyewaan dirancang sederhana agar kamu bisa
                    mempersiapkan petualangan tanpa proses yang rumit.
                </p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4">

                <div class="col">
                    <div class="rental-step">

                        <div class="rental-step-top">
                            <div class="rental-step-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <span class="rental-step-number">01</span>
                        </div>

                        <h5>Pilih Peralatan</h5>

                        <p>
                            Kunjungi katalog dan pilih perlengkapan
                            outdoor sesuai kebutuhan petualanganmu.
                            Periksa detail dan harga sebelum melanjutkan.
                        </p>

                    </div>
                </div>

                <div class="col">
                    <div class="rental-step">

                        <div class="rental-step-top">
                            <div class="rental-step-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <span class="rental-step-number">02</span>
                        </div>

                        <h5>Isi Formulir</h5>

                        <p>
                            Lengkapi nama, nomor HP, foto KTP,
                            jumlah peralatan, serta tanggal mulai
                            dan pengembalian penyewaan.
                        </p>

                    </div>
                </div>

                <div class="col">
                    <div class="rental-step">

                        <div class="rental-step-top">
                            <div class="rental-step-icon">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <span class="rental-step-number">03</span>
                        </div>

                        <h5>Konfirmasi Admin</h5>

                        <p>
                            Admin akan memeriksa pengajuan penyewaan
                            dan ketersediaan peralatan yang kamu pesan.
                        </p>

                    </div>
                </div>

                <div class="col">
                    <div class="rental-step">

                        <div class="rental-step-top">
                            <div class="rental-step-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <span class="rental-step-number">04</span>
                        </div>

                        <h5>Lakukan Pembayaran</h5>

                        <p>
                            Setelah disetujui, lakukan pembayaran
                            melalui metode yang tersedia dan unggah
                            bukti pembayaran jika diperlukan.
                        </p>

                    </div>
                </div>

                <div class="col">
                    <div class="rental-step">

                        <div class="rental-step-top">
                            <div class="rental-step-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <span class="rental-step-number">05</span>
                        </div>

                        <h5>Ambil Peralatan</h5>

                        <p>
                            Setelah pembayaran diverifikasi,
                            datang ke lokasi OutdoorRent sesuai
                            jadwal pengambilan.
                        </p>

                    </div>
                </div>

            </div>

            <div class="text-center">

                <div class="rental-note">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>
                        Pastikan tanggal pengambilan dan pengembalian
                        sudah sesuai sebelum mengajukan penyewaan.
                    </span>
                </div>

            </div>

            <div class="text-center mt-4">
                <a href="{{ route('alat.index') }}" class="hero-button">
                    Mulai Menyewa
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>

    </section>


    <!-- =================================
         TENTANG KAMI
    ================================= -->

    <section class="section about-section" id="tentang">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="about-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=1000"
                            alt="Kegiatan camping OutdoorRent"
                            class="about-image">

                        <div class="about-image-label">
                            <h5>OutdoorRent.</h5>
                            <p>Teman perjalanan setiap petualangan.</p>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="about-content">

                        <span class="about-subtitle">
                            About OutdoorRent
                        </span>

                        <h2>
                            Temukan Perlengkapan Terbaik untuk Setiap Petualangan.
                        </h2>

                        <p>
                            OutdoorRent merupakan platform penyewaan peralatan
                            outdoor yang menyediakan berbagai perlengkapan untuk
                            mendukung kegiatan camping, hiking, dan aktivitas
                            petualangan alam lainnya.
                        </p>

                        <p>
                            Melalui website OutdoorRent, pelanggan dapat melihat
                            katalog peralatan, mengajukan penyewaan, melakukan
                            pembayaran, serta memantau status pesanan dengan
                            lebih mudah.
                        </p>

                        <div class="about-feature">

                            <div class="about-feature-icon">
                                <i class="bi bi-backpack"></i>
                            </div>

                            <div>
                                <h6>Beragam Peralatan Outdoor</h6>
                                <span>Pilihan perlengkapan untuk berbagai aktivitas.</span>
                            </div>

                        </div>

                        <div class="about-feature">

                            <div class="about-feature-icon">
                                <i class="bi bi-laptop"></i>
                            </div>

                            <div>
                                <h6>Penyewaan Online</h6>
                                <span>Pengajuan penyewaan melalui website dengan mudah.</span>
                            </div>

                        </div>

                        <div class="about-feature">

                            <div class="about-feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <div>
                                <h6>Proses Pembayaran Terpantau</h6>
                                <span>Pantau status pembayaran dan penyewaan.</span>
                            </div>

                        </div>

                        <a href="{{ route('alat.index') }}" class="hero-button">
                            Jelajahi Katalog
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =================================
         LOKASI OUTDOORRENT
    ================================= -->

    <section class="section location-section" id="lokasi">

        <div class="container">

            <div class="section-heading">

                <h2>Kunjungi Lokasi Kami</h2>

                <p>
                    Temukan area lokasi OutdoorRent dan lihat petunjuk
                    arah melalui Google Maps.
                </p>

            </div>

            <div class="location-wrapper">

                <div class="row g-3">

                    <div class="col-lg-4">

                        <div class="location-info">

                            <span class="location-badge">
                                <i class="bi bi-geo-alt-fill"></i>
                                Our Location
                            </span>

                            <h3>
                                Temukan Kami di Bogor.
                            </h3>

                            <p class="location-description">
                                OutdoorRent hadir untuk membantu kebutuhan
                                penyewaan perlengkapan outdoor.
                                Silakan lihat area lokasi kami melalui peta.
                            </p>

                            <div class="location-detail">

                                <i class="bi bi-geo-alt-fill"></i>

                                <div>
                                    <h6>Area Lokasi</h6>

                                    <p>
                                        Pakansari, Cibinong,
                                        Kabupaten Bogor,
                                        Jawa Barat, Indonesia.
                                    </p>
                                </div>

                            </div>

                            <div class="location-detail">

                                <i class="bi bi-pin-map-fill"></i>

                                <div>
                                    <h6>Wilayah</h6>

                                    <p>
                                        Kecamatan Cibinong,
                                        Kabupaten Bogor.
                                    </p>
                                </div>

                            </div>

                            <div class="location-detail">

                                <i class="bi bi-map-fill"></i>

                                <div>
                                    <h6>Petunjuk Lokasi</h6>

                                    <p>
                                        Gunakan Google Maps untuk melihat
                                        area lokasi dan mendapatkan petunjuk arah.
                                    </p>
                                </div>

                            </div>

                            <a
                                href="https://www.google.com/maps/search/?api=1&query=Pakansari%2C+Cibinong%2C+Kabupaten+Bogor%2C+Jawa+Barat"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="location-button">

                                Buka Google Maps
                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </div>

                    </div>

                    <div class="col-lg-8">

                        <div class="location-map-wrapper">

                            <iframe
                                class="location-map"
                                src="https://maps.google.com/maps?q=Pakansari%2C%20Cibinong%2C%20Bogor&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>

                            <div class="location-map-caption">

                                <i class="bi bi-geo-alt-fill"></i>

                                <div>
                                    <h6>OutdoorRent</h6>
                                    <span>Area Pakansari, Cibinong, Bogor</span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <p class="text-center mt-3 text-secondary" style="font-size: 11px;">
                * Lokasi pada peta menunjukkan area Pakansari, bukan titik alamat toko yang spesifik.
            </p>

        </div>

    </section>


    <!-- =================================
         FOOTER / KONTAK
    ================================= -->

    <footer id="kontak">

        <div class="container">

            <div class="row g-5">

                <!-- BRAND -->
                <div class="col-lg-5">

                    <a href="{{ route('home') }}" class="footer-brand">
                        <i class="bi bi-mountains"></i>
                        OutdoorRent.
                    </a>

                    <p class="footer-description">
                        Your trusted partner for outdoor equipment rental.
                        Temukan berbagai perlengkapan untuk camping, hiking,
                        dan petualangan alam lainnya bersama OutdoorRent.
                    </p>

                    <div class="footer-social">

                        <a href="#kontak" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#kontak" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#kontak" aria-label="Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>

                    </div>

                </div>

                <!-- NAVIGASI -->
                <div class="col-lg-3 col-md-6">

                    <h6 class="footer-heading">Navigasi</h6>

                    <ul class="footer-links">

                        <li>
                            <a href="{{ route('home') }}">
                                <i class="bi bi-chevron-right"></i>
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('alat.index') }}">
                                <i class="bi bi-chevron-right"></i>
                                Katalog
                            </a>
                        </li>

                        <li>
                            <a href="#tentang">
                                <i class="bi bi-chevron-right"></i>
                                Tentang Kami
                            </a>
                        </li>

                        <li>
                            <a href="#cara-penyewaan">
                                <i class="bi bi-chevron-right"></i>
                                Cara Menyewa
                            </a>
                        </li>

                        <li>
                            <a href="#lokasi">
                                <i class="bi bi-chevron-right"></i>
                                Lokasi
                            </a>
                        </li>

                    </ul>

                </div>

                <!-- KONTAK -->
                <div class="col-lg-4 col-md-6">

                    <h6 class="footer-heading">Informasi Kontak</h6>

                    <div class="footer-contact-item">

                        <i class="bi bi-geo-alt-fill"></i>

                        <p>
                            <strong class="text-white">Lokasi</strong><br>
                            Pakansari, Cibinong,<br>
                            Kabupaten Bogor, Jawa Barat.
                        </p>

                    </div>

                    <div class="footer-contact-item">

                        <i class="bi bi-map-fill"></i>

                        <p>
                            <strong class="text-white">Petunjuk Arah</strong><br>
                            <a
                                href="https://www.google.com/maps/search/?api=1&query=Pakansari+Cibinong+Bogor"
                                target="_blank"
                                rel="noopener noreferrer">
                                Lihat area lokasi melalui Google Maps
                            </a>
                        </p>

                    </div>

                    <div class="footer-contact-item">

                        <i class="bi bi-compass-fill"></i>

                        <p>
                            <strong class="text-white">Layanan</strong><br>
                            Penyewaan Peralatan Outdoor
                        </p>

                    </div>

                </div>

            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} OutdoorRent. All Rights Reserved.
            </div>

        </div>

    </footer>

</body>

</html>