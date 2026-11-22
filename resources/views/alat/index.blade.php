<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Peralatan | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #234b35;
            --secondary: #789477;
            --dark: #17251c;
            --light: #f7f8f5;
            --muted: #7c857d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        a {
            text-decoration: none;
        }

        /* ================= NAVBAR ================= */

        .hero-navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 30px 0;
            z-index: 100;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand i {
            margin-right: 7px;
        }

        .brand span {
            color: #c2d5bd;
        }

        .nav-pill {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 50px;
            background: rgba(255, 255, 255, .12);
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
            background: rgba(255, 255, 255, .2);
        }

        .nav-pill a.active {
            background: white;
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            justify-content: end;
            gap: 10px;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: rgba(255, 255, 255, .15);
            transition: .3s;
        }

        .nav-icon:hover {
            background: white;
            color: var(--primary);
        }

        /* ================= HEADER ================= */

        .catalog-header {
            position: relative;
            min-height: 350px;
            display: flex;
            align-items: center;
            padding: 145px 0 65px;

            background:
                linear-gradient(90deg, rgba(23, 37, 28, .95), rgba(35, 75, 53, .75)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .header-content {
            max-width: 650px;
            color: white;
        }

        .header-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 30px;
            background: rgba(255, 255, 255, .12);
            color: #dce8d9;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .header-content h1 {
            font-size: clamp(34px, 5vw, 48px);
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 13px;
        }

        .header-content p {
            color: rgba(255, 255, 255, .75);
            font-size: 14px;
            line-height: 1.8;
            max-width: 530px;
        }

        /* ================= KATALOG ================= */

        .catalog-section {
            padding: 55px 0 75px;
        }

        .section-title h2 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin-bottom: 7px;
        }

        .section-title p {
            font-size: 13px;
            color: var(--muted);
        }

        .product-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 30px;
            background: #e8eee7;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        /* ================= SEARCH ================= */

        .search-panel {
            background: white;
            padding: 18px;
            border-radius: 13px;
            border: 1px solid #e9eee8;
            margin: 25px 0 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .025);
        }

        .search-heading {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 11px;
        }

        .search-wrapper {
            position: relative;
        }

        .search-wrapper .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            font-size: 16px;
        }

        .search-input {
            width: 100%;
            height: 45px;
            padding: 0 43px;
            border: 1px solid #e2e9e1;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            transition: .3s;
        }

        .search-input:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(120, 148, 119, .12);
        }

        .clear-search {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #929b93;
            font-size: 16px;
            display: none;
        }

        .clear-search.show {
            display: block;
        }

        .category-select {
            width: 100%;
            height: 45px;
            padding: 0 12px;
            border: 1px solid #e2e9e1;
            border-radius: 9px;
            background: white;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #535d55;
        }

        .category-select:focus {
            border-color: var(--secondary);
        }

        .search-hint {
            margin-top: 10px;
            font-size: 10px;
            color: #929b93;
        }

        /* ================= PRODUCT CARD ================= */

        .product-card {
            height: 100%;
            background: white;
            border: 1px solid #e9eee8;
            border-radius: 12px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(35, 75, 53, .08);
        }

        /* GAMBAR PRODUK */

        .product-image {
    height: 200px;
    position: relative;
    overflow: hidden;
    background: #f3f5f1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image img {
    width: 200px;
    height: 200px;
    object-fit: contain;
    object-position: center;
    transition: .4s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

@media (max-width: 576px) {
    .product-image {
        height: 170px;
    }

    .product-image img {
        width: 170px;
        height: 170px;
    }
}

        /* LABEL KATEGORI */

        .product-category {
            position: absolute;
            top: 9px;
            left: 9px;
            background: rgba(255, 255, 255, .95);
            color: var(--primary);
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        /* KONTEN PRODUK */

        .product-content {
            padding: 13px;
        }

        .product-content h5 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .product-description {
            color: #858d86;
            font-size: 10px;
            line-height: 1.6;
            min-height: 34px;
            margin-bottom: 10px;
        }

        /* HARGA DAN STOK */

        .product-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 9px 0;
            border-top: 1px solid #edf0ec;
            border-bottom: 1px solid #edf0ec;
            margin-bottom: 11px;
        }

        .product-price small {
            display: block;
            color: #929a93;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .product-price strong {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
        }

        .product-stock {
            text-align: right;
            color: #858d86;
            font-size: 9px;
        }

        .product-stock strong {
            display: block;
            color: #3d8751;
            font-size: 10px;
            margin-top: 4px;
        }

        /* TOMBOL SEWA */

        .btn-rent {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px;
            border: none;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font-size: 10px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-rent:hover {
            background: #315e43;
            color: white;
        }

        /* ================= EMPTY STATE ================= */

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            background: white;
            border: 1px dashed #dce5db;
            border-radius: 16px;
        }

        .empty-state i {
            font-size: 40px;
            color: #a3b6a1;
        }

        .empty-state h5 {
            font-size: 16px;
            font-weight: 800;
            margin-top: 13px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
        }

        /* ================= INFORMATION ================= */

        .info-section {
            background: white;
            padding: 55px 0;
        }

        .info-card {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .info-icon {
            min-width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf3eb;
            color: var(--primary);
            border-radius: 12px;
            font-size: 20px;
        }

        .info-card h6 {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .info-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        /* ================= FOOTER ================= */

        footer {
            background: #17251c;
            color: white;
            padding: 40px 0 22px;
        }

        .footer-brand {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .footer-brand span {
            color: #a9c4a5;
        }

        .footer-description {
            color: rgba(255, 255, 255, .6);
            font-size: 11px;
            line-height: 1.8;
            max-width: 350px;
        }

        .footer-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .footer-links a {
            display: block;
            color: rgba(255, 255, 255, .65);
            font-size: 11px;
            margin-bottom: 10px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .12);
            margin-top: 30px;
            padding-top: 18px;
            color: rgba(255, 255, 255, .45);
            font-size: 10px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 991px) {
            .hero-navbar {
                padding: 20px 0;
            }

            .nav-pill {
                margin-top: 15px;
                flex-wrap: wrap;
                border-radius: 15px;
            }

            .nav-actions {
                display: none;
            }

            .catalog-header {
                padding-top: 190px;
            }
        }

        @media (max-width: 576px) {
            .catalog-header {
                min-height: 390px;
                padding: 180px 0 45px;
            }

            .header-content h1 {
                font-size: 34px;
            }

            .catalog-section {
                padding: 40px 0 55px;
            }

            .product-image {
                height: 135px;
                padding: 8px;
            }

            .product-content {
                padding: 11px;
            }

            .product-content h5 {
                font-size: 12px;
            }

            .product-description {
                font-size: 9px;
                min-height: 32px;
            }

            .product-price strong {
                font-size: 11px;
            }

            .btn-rent {
                font-size: 9px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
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
                        <a href="{{ route('alat.index') }}" class="active">Katalog</a>
                        <a href="{{ route('home') }}#keunggulan">Service</a>
                        <a href="{{ route('home') }}#cara-penyewaan">Cara Sewa</a>
                        <a href="{{ route('home') }}#kontak">Contact</a>
                    </nav>
                </div>

                <div class="col-lg-3 d-flex justify-content-end">
                    <div class="nav-actions">
                        <a href="#searchProduct" class="nav-icon" title="Cari peralatan">
                            <i class="bi bi-search"></i>
                        </a>

                        <a href="#daftar-alat" class="nav-icon" title="Lihat peralatan">
                            <i class="bi bi-bag"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </header>


    <!-- HEADER KATALOG -->
    <section class="catalog-header">

        <div class="container">
            <div class="header-content">

                <div class="header-label">
                    <i class="bi bi-compass"></i>
                    OUTDOOR EQUIPMENT COLLECTION
                </div>

                <h1>Temukan Peralatan untuk Petualanganmu.</h1>

                <p>
                    Pilih berbagai perlengkapan camping, hiking, dan aktivitas outdoor.
                    Temukan barang yang kamu butuhkan dan pesan dengan mudah melalui OutdoorRent.
                </p>

            </div>
        </div>

    </section>


    <!-- DAFTAR KATALOG -->
    <section class="catalog-section" id="daftar-alat">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 section-title">

                <div>
                    <h2>Jelajahi Peralatan</h2>
                    <p>Temukan perlengkapan yang sesuai dengan kebutuhanmu.</p>
                </div>

                <div class="product-count">
                    <i class="bi bi-box-seam"></i>
                    <span>{{ $alats->count() }} Produk</span>
                </div>

            </div>


            <!-- SEARCH BAR -->
            <div class="search-panel">

                <div class="search-heading">
                    Cari Peralatan yang Ingin Kamu Sewa
                </div>

                <div class="row g-3">

                    <div class="col-lg-8">

                        <div class="search-wrapper">

                            <i class="bi bi-search search-icon"></i>

                            <input
                                type="text"
                                id="searchProduct"
                                class="search-input"
                                placeholder="Contoh: Tenda Camping, Carrier, Sleeping Bag..."
                                autocomplete="off"
                            >

                            <button type="button" class="clear-search" id="clearSearch"
                                aria-label="Hapus pencarian">
                                <i class="bi bi-x-circle-fill"></i>
                            </button>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <select id="filterCategory" class="category-select">

                            <option value="">Semua Kategori</option>

                            @foreach ($alats->pluck('kategori')->filter()->unique() as $kategori)
                                <option value="{{ strtolower($kategori) }}">
                                    {{ $kategori }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="search-hint" id="searchStatus" aria-live="polite">
                    <i class="bi bi-info-circle me-1"></i>
                    Ketik nama peralatan untuk menemukan barang yang ingin disewa.
                </div>

            </div>


            <!-- PRODUK -->
            <div class="row g-4" id="productList">

                @forelse ($alats as $alat)

                    @php
                        $nama = strtolower($alat->nama_alat);

                        $gambarDefault = 'https://placehold.co/600x400/e8eee7/234b35?text=Outdoor+Equipment';

                        if (str_contains($nama, 'tenda')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=600';
                        } elseif (str_contains($nama, 'carrier') || str_contains($nama, 'tas')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=600';
                        } elseif (str_contains($nama, 'sleeping')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=600';
                        } elseif (str_contains($nama, 'sepatu')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=600';
                        } elseif (str_contains($nama, 'lampu')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1504851149312-7a075b496cc7?w=600';
                        } elseif (str_contains($nama, 'kompor')) {
                            $gambarDefault = 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=600';
                        }
                    @endphp

                    <div class="col-lg-4 col-md-6 product-item"
                        data-name="{{ strtolower($alat->nama_alat) }}"
                        data-category="{{ strtolower($alat->kategori ?? '') }}"
                        data-description="{{ strtolower($alat->deskripsi ?? '') }}">

                        <div class="product-card">

                            <div class="product-image">

                                @if ($alat->gambar)
                                    <img
                                        src="{{ asset('gambar_alat/' . $alat->gambar) }}"
                                        alt="{{ $alat->nama_alat }}"
                                        onerror="this.onerror=null; this.src='{{ $gambarDefault }}';">
                                @else
                                    <img
                                        src="{{ $gambarDefault }}"
                                        alt="{{ $alat->nama_alat }}">
                                @endif

                                <span class="product-category">
                                    {{ $alat->kategori ?? 'Peralatan Outdoor' }}
                                </span>

                            </div>

                            <div class="product-content">

                                <h5>{{ $alat->nama_alat }}</h5>

                                <p class="product-description">
                                    {{ $alat->deskripsi
                                        ? \Illuminate\Support\Str::limit($alat->deskripsi, 85)
                                        : 'Perlengkapan outdoor untuk mendukung aktivitas petualanganmu.' }}
                                </p>

                                <div class="product-info">

                                    <div class="product-price">
                                        <small>Harga sewa / hari</small>

                                        <strong>
                                            Rp{{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="product-stock">
                                        Stok tersedia

                                        @if ($alat->stok > 0)
                                            <strong>{{ $alat->stok }} Unit</strong>
                                        @else
                                            <strong class="stock-empty">Habis</strong>
                                        @endif

                                    </div>

                                </div>

                                @if ($alat->stok > 0)

                                    <a href="{{ route('penyewaan.create', $alat->id) }}"
                                        class="btn-rent">
                                        <i class="bi bi-bag-plus"></i>
                                        Sewa Sekarang
                                    </a>

                                @else

                                    <button class="btn-rent btn-disabled" disabled>
                                        <i class="bi bi-x-circle"></i>
                                        Stok Tidak Tersedia
                                    </button>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-state">
                            <i class="bi bi-box-seam"></i>
                            <h5>Belum Ada Peralatan</h5>
                            <p>Belum ada produk yang tersedia di katalog saat ini.</p>
                        </div>

                    </div>

                @endforelse

            </div>


            <!-- HASIL PENCARIAN KOSONG -->
            <div class="empty-state mt-4 d-none" id="noSearchResult">

                <i class="bi bi-search"></i>

                <h5>Barang Tidak Ditemukan</h5>

                <p>
                    Maaf, barang yang kamu cari belum tersedia.
                    Coba gunakan kata kunci lainnya.
                </p>

                <button type="button" class="btn-rent mx-auto mt-3"
                    id="resetSearch" style="max-width: 180px;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Pencarian
                </button>

            </div>

        </div>

    </section>


    <!-- KEUNGGULAN -->
    <section class="info-section">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>
                            <h6>Peralatan Terawat</h6>
                            <p>Perlengkapan diperhatikan kondisinya agar nyaman digunakan.</p>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <div>
                            <h6>Harga Terjangkau</h6>
                            <p>Pilih perlengkapan sesuai kebutuhan dan anggaranmu.</p>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>

                        <div>
                            <h6>Proses Mudah</h6>
                            <p>Temukan barang dan lanjutkan proses penyewaan dengan mudah.</p>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer id="kontak">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-6">

                    <div class="footer-brand">
                        <i class="bi bi-mountains"></i>
                        OutdoorRent<span>.</span>
                    </div>

                    <p class="footer-description">
                        OutdoorRent menyediakan berbagai pilihan perlengkapan
                        outdoor untuk mendukung aktivitas petualanganmu.
                    </p>

                </div>

                <div class="col-lg-3 col-6">

                    <h6 class="footer-title">Navigasi</h6>

                    <div class="footer-links">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('alat.index') }}">Katalog</a>
                        <a href="{{ route('home') }}#keunggulan">Service</a>
                        <a href="{{ route('home') }}#cara-penyewaan">Cara Sewa</a>
                    </div>

                </div>

                <div class="col-lg-3 col-6">

                    <h6 class="footer-title">Katalog</h6>

                    <div class="footer-links">
                        <a href="#searchProduct">Cari Peralatan</a>
                        <a href="#daftar-alat">Daftar Produk</a>
                    </div>

                </div>

            </div>

            <div class="footer-bottom text-center">
                © {{ date('Y') }} OutdoorRent. All Rights Reserved.
            </div>

        </div>

    </footer>


    <!-- JAVASCRIPT PENCARIAN -->
    <script>
        const searchInput = document.getElementById('searchProduct');
        const categoryFilter = document.getElementById('filterCategory');
        const clearSearch = document.getElementById('clearSearch');
        const resetSearch = document.getElementById('resetSearch');
        const noResult = document.getElementById('noSearchResult');
        const searchStatus = document.getElementById('searchStatus');

        const products = document.querySelectorAll('.product-item');

        function filterProducts() {

            const keyword = searchInput.value.toLowerCase().trim();
            const category = categoryFilter.value.toLowerCase();

            let visibleCount = 0;

            products.forEach(product => {

                const name = product.dataset.name || '';
                const productCategory = product.dataset.category || '';
                const description = product.dataset.description || '';

                const matchKeyword =
                    name.includes(keyword) ||
                    description.includes(keyword) ||
                    productCategory.includes(keyword);

                const matchCategory =
                    category === '' || productCategory === category;

                if (matchKeyword && matchCategory) {
                    product.classList.remove('d-none');
                    visibleCount++;
                } else {
                    product.classList.add('d-none');
                }

            });

            if (products.length > 0 && visibleCount === 0) {
                noResult.classList.remove('d-none');
            } else {
                noResult.classList.add('d-none');
            }

            if (keyword !== '' || category !== '') {
                searchStatus.innerHTML =
                    '<i class="bi bi-check-circle me-1"></i> ' +
                    visibleCount + ' barang ditemukan.';
            } else {
                searchStatus.innerHTML =
                    '<i class="bi bi-info-circle me-1"></i> ' +
                    'Ketik nama peralatan untuk menemukan barang yang ingin disewa.';
            }

            clearSearch.classList.toggle('show', keyword !== '');
        }

        function resetFilters() {
            searchInput.value = '';
            categoryFilter.value = '';
            filterProducts();
            searchInput.focus();
        }

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);

        clearSearch.addEventListener('click', resetFilters);
        resetSearch.addEventListener('click', resetFilters);
    </script>

</body>

</html>