<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alat | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #012d1d;
            --primary-light: #1b4332;
            --secondary: #2c694e;
            --background: #eef5ee;
            --surface: #ffffff;
            --surface-soft: #f5f9f5;
            --text: #17251c;
            --muted: #7b897f;
            --border: #e5ece5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 255px;
            background: var(--primary);
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 45px;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .12);
            color: #b1d8bd;
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: #95d4b3;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: rgba(255, 255, 255, .45);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 9px;
            color: rgba(255, 255, 255, .68);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-menu a i {
            font-size: 18px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--primary-light);
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 10px 5px;
            border-top: 1px solid rgba(255, 255, 255, .13);
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 5px 16px;
        }

        .admin-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--secondary);
            color: white;
            font-size: 17px;
        }

        .admin-info strong {
            display: block;
            color: white;
            font-size: 12px;
        }

        .admin-info span {
            color: #a8c8b2;
            font-size: 10px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            border: 0;
            border-radius: 8px;
            background: rgba(255, 255, 255, .09);
            color: white;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, .17);
        }

        /* MAIN */
        .main-wrapper {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 68px;
            position: sticky;
            top: 0;
            z-index: 900;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }

        .breadcrumb-text {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .breadcrumb-text strong {
            color: var(--text);
        }

        .top-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .top-profile-info {
            text-align: right;
        }

        .top-profile-info strong {
            display: block;
            font-size: 12px;
        }

        .top-profile-info span {
            color: var(--muted);
            font-size: 10px;
        }

        .top-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            font-size: 16px;
        }

        .content {
            padding: 32px 35px 25px;
        }

        /* PAGE HEADING */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 27px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 10px;
            border-radius: 20px;
            background: #dcefe2;
            color: #245c3d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .eyebrow-dot {
            width: 6px;
            height: 6px;
            background: #2c8051;
            border-radius: 50%;
        }

        .page-heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin: 0 0 7px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 17px;
            border: 0;
            border-radius: 9px;
            background: var(--primary-light);
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-add:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 19px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(25, 55, 35, .025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #eaf2eb;
            color: var(--secondary);
            font-size: 17px;
        }

        .stat-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--text);
        }

        .stat-description {
            margin-top: 7px;
            color: var(--muted);
            font-size: 10px;
        }

        /* ALERT */
        .alert {
            border: 0;
            border-radius: 9px;
            font-size: 12px;
        }

        /* TABLE */
        .table-card {
            overflow: hidden;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(25, 55, 35, .025);
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
        }

        .table-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
        }

        .table-heading p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .data-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eaf2eb;
            color: var(--primary-light);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 17px 23px;
            background: #fcfdfc;
            border-bottom: 1px solid var(--border);
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 350px;
        }

        .search-box i {
            position: absolute;
            top: 10px;
            left: 12px;
            color: var(--muted);
            font-size: 15px;
        }

        .search-box input,
        .filter-select {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f5f8f5;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .search-box input {
            padding-left: 36px;
        }

        .search-box input:focus,
        .filter-select:focus {
            border-color: #8eaf96;
            background: white;
            box-shadow: 0 0 0 3px rgba(44, 105, 78, .08);
        }

        .filter-select {
            width: 175px;
        }

        .table-responsive {
            padding: 0 15px;
        }

        .table {
            margin: 0;
            min-width: 850px;
        }

        .table thead th {
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            color: #89958b;
            background: white;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            border-color: #edf1ed;
            color: #536057;
            font-size: 11px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f9fcf9;
        }

        .number-cell {
            color: #9ba69d !important;
            text-align: center;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 220px;
        }

        .product-image {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 9px;
            background: #edf3ed;
            color: var(--secondary);
            font-size: 19px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-name {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .product-description {
            display: block;
            max-width: 220px;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            white-space: normal;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 6px;
            background: #edf3ed;
            color: #41634a;
            font-size: 10px;
            font-weight: 700;
        }

        .price {
            color: var(--text);
            font-weight: 800;
            white-space: nowrap;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            background: #e5f4e9;
            color: #276340;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .stock-badge.low {
            background: #fff2df;
            color: #a66a16;
        }

        .stock-badge.empty {
            background: #fdebea;
            color: #bd4b43;
        }

        .action-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .btn-edit,
        .btn-delete {
            width: 31px;
            height: 31px;
            display: inline-grid;
            place-items: center;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-edit {
            background: #edf3ed;
            color: #315c3e;
        }

        .btn-edit:hover {
            background: #dceade;
            color: var(--primary);
        }

        .btn-delete {
            background: #fff0ee;
            color: #c15b50;
        }

        .btn-delete:hover {
            background: #fbdedb;
            color: #a83e33;
        }

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: #a8b8aa;
            font-size: 36px;
        }

        .empty-state h6 {
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 11px;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 15px 23px;
            background: #f8faf8;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }

        .page-footer {
            padding: 25px 0 5px;
            color: #9aa69c;
            text-align: center;
            font-size: 10px;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content {
                padding: 27px 25px;
            }
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 75px;
                padding: 23px 9px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-name,
            .menu-label,
            .sidebar-menu a span,
            .admin-info,
            .logout-btn span {
                display: none;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 13px 8px;
            }

            .sidebar-menu a i {
                font-size: 20px;
            }

            .admin-card {
                justify-content: center;
            }

            .logout-btn {
                justify-content: center;
            }

            .main-wrapper {
                margin-left: 75px;
            }
        }

        @media (max-width: 650px) {
            .topbar {
                padding: 0 17px;
            }

            .content {
                padding: 22px 15px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-number {
                font-size: 23px;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
                max-width: none;
            }

            .filter-select {
                width: 100%;
            }

            .table-heading {
                padding: 17px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .top-profile-info {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="brand">
            <div class="brand-icon">
                <i class="bi bi-mountains"></i>
            </div>
            <div class="brand-name">OutdoorRent<span>.</span></div>
        </a>

        <div class="menu-label">Navigasi Utama</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.alat.index') }}" class="active">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Alat</span>
            </a>

            <a href="{{ route('admin.penyewaan.index') }}">
                <i class="bi bi-receipt"></i>
                <span>Data Penyewaan</span>
            </a>

            <a href="{{ route('admin.pembayaran.index') }}">
                <i class="bi bi-credit-card"></i>
                <span>Data Pembayaran</span>
            </a>

            <a href="{{ route('alat.index') }}">
                <i class="bi bi-shop"></i>
                <span>Lihat Katalog</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="admin-card">
                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="admin-info">
                    <strong>Administrator</strong>
                    <span><i class="bi bi-circle-fill me-1" style="font-size:6px"></i> Online</span>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn"
                    onclick="return confirm('Yakin ingin keluar dari akun admin?')">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>

        </div>
    </aside>


    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="breadcrumb-text">
                <span>Console</span>
                <i class="bi bi-chevron-right" style="font-size:10px"></i>
                <strong>Operasional</strong>
            </div>

            <div class="top-profile">
                <div class="top-profile-info">
                    <strong>Administrator</strong>
                    <span>Pengelola OutdoorRent</span>
                </div>
                <div class="top-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>


        <!-- CONTENT -->
        <main class="content">

            <!-- ALERT SUCCESS -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ALERT ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <strong><i class="bi bi-exclamation-circle me-2"></i>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- PAGE HEADING -->
            <div class="page-heading">
                <div>
                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        Inventaris Peralatan
                    </div>

                    <h1>Kelola Alat Outdoor</h1>

                    <p>
                        Pantau ketersediaan, jumlah stok, dan tarif sewa seluruh
                        perlengkapan OutdoorRent.
                    </p>
                </div>

                <a href="{{ route('admin.alat.create') }}" class="btn-add">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Alat Baru
                </a>
            </div>


            <!-- STATISTICS -->
            @php
                $totalAlat = $alats->count();
                $totalStok = $alats->sum('stok');
                $totalKategori = $alats->pluck('kategori')->unique()->count();
                $stokMenipis = $alats->filter(function ($alat) {
                    return $alat->stok > 0 && $alat->stok <= 3;
                })->count();
            @endphp

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Alat Terdaftar</span>
                        <div class="stat-icon">
                            <i class="bi bi-layers"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $totalAlat }}</div>
                    <div class="stat-description">Jenis peralatan dalam inventaris</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Unit Stok Fisik</span>
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $totalStok }}</div>
                    <div class="stat-description">Total unit seluruh peralatan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Kategori Peralatan</span>
                        <div class="stat-icon">
                            <i class="bi bi-grid"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $totalKategori }}</div>
                    <div class="stat-description">Kelompok kategori terdaftar</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Stok Menipis</span>
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $stokMenipis }}</div>
                    <div class="stat-description">Alat dengan stok 1 sampai 3 unit</div>
                </div>

            </section>


            <!-- TABLE CARD -->
            <section class="table-card">

                <div class="table-heading">
                    <div>
                        <h5>Daftar Alat Outdoor</h5>
                        <p>Kelola seluruh data perlengkapan yang tersedia untuk disewakan.</p>
                    </div>

                    <div class="data-count">
                        <i class="bi bi-box-seam me-1"></i>
                        {{ $totalAlat }} Alat
                    </div>
                </div>


                <!-- SEARCH AND FILTER -->
                <div class="toolbar">

                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari nama alat outdoor...">
                    </div>

                    <select class="filter-select" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        @foreach ($alats->pluck('kategori')->unique()->filter() as $kategori)
                            <option value="{{ strtolower($kategori) }}">
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>

                    <select class="filter-select" id="stockFilter">
                        <option value="">Semua Status Stok</option>
                        <option value="tersedia">Stok Tersedia</option>
                        <option value="menipis">Stok Menipis</option>
                        <option value="habis">Stok Habis</option>
                    </select>

                </div>


                <!-- DATA TABLE -->
                <div class="table-responsive">

                    <table class="table" id="alatTable">

                        <thead>
                            <tr>
                                <th class="text-center" style="width:55px">No.</th>
                                <th>Alat & Deskripsi</th>
                                <th>Kategori</th>
                                <th>Harga Sewa / Hari</th>
                                <th class="text-center">Status Stok</th>
                                <th class="text-end" style="width:110px">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($alats as $alat)

                                @php
                                    $stok = (int) $alat->stok;

                                    if ($stok <= 0) {
                                        $statusStok = 'habis';
                                        $labelStok = 'Stok Habis';
                                        $badgeClass = 'empty';
                                    } elseif ($stok <= 3) {
                                        $statusStok = 'menipis';
                                        $labelStok = 'Stok Menipis';
                                        $badgeClass = 'low';
                                    } else {
                                        $statusStok = 'tersedia';
                                        $labelStok = 'Tersedia';
                                        $badgeClass = '';
                                    }
                                @endphp

                                <tr class="alat-row" data-name="{{ strtolower($alat->nama_alat) }}"
                                    data-category="{{ strtolower($alat->kategori) }}" data-stock="{{ $statusStok }}">

                                    <td class="number-cell">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="product-info">

                                            <div class="product-image">
                                                @if ($alat->gambar && file_exists(public_path('gambar_alat/' . $alat->gambar)))
                                                    <img src="{{ asset('gambar_alat/' . $alat->gambar) }}"
                                                        alt="{{ $alat->nama_alat }}">
                                                @else
                                                    <i class="bi bi-backpack"></i>
                                                @endif
                                            </div>

                                            <div>
                                                <span class="product-name">
                                                    {{ $alat->nama_alat }}
                                                </span>

                                                <span class="product-description">
                                                    {{ $alat->deskripsi ?: 'Tidak ada deskripsi alat.' }}
                                                </span>
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        <span class="category-badge">
                                            {{ $alat->kategori }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            Rp{{ number_format($alat->harga_sewa, 0, ',', '.') }}
                                        </span>
                                        <span class="d-block text-muted mt-1" style="font-size:9px">
                                            / 24 jam
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            <span class="stock-badge {{ $badgeClass }}">
                                                <i class="bi bi-circle-fill" style="font-size:6px"></i>
                                                {{ $labelStok }}
                                            </span>
                                            <span class="text-muted" style="font-size:9px">
                                                {{ $stok }} unit fisik
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <a href="{{ route('admin.alat.edit', $alat->id) }}" class="btn-edit"
                                                title="Ubah Alat">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.alat.destroy', $alat->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus {{ $alat->nama_alat }}?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete" title="Hapus Alat">
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h6>Belum Ada Data Alat</h6>
                                        <p>Tambahkan peralatan outdoor untuk mulai mengelola inventaris.</p>

                                        <a href="{{ route('admin.alat.create') }}" class="btn-add">
                                            <i class="bi bi-plus-lg"></i>
                                            Tambah Alat
                                        </a>
                                    </td>
                                </tr>

                            @endforelse

                            <tr id="noSearchResult" style="display:none">
                                <td colspan="6" class="empty-state">
                                    <i class="bi bi-search"></i>
                                    <h6>Data Tidak Ditemukan</h6>
                                    <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- TABLE FOOTER -->
                <div class="table-footer">
                    <span id="resultCount">
                        Menampilkan {{ $totalAlat }} dari {{ $totalAlat }} alat outdoor
                    </span>

                    <span>
                        <i class="bi bi-shield-check me-1"></i>
                        Data inventaris OutdoorRent
                    </span>
                </div>

            </section>


            <footer class="page-footer">
                © {{ date('Y') }} OutdoorRent. Sistem Manajemen Penyewaan Peralatan Outdoor.
            </footer>

        </main>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const stockFilter = document.getElementById('stockFilter');
            const rows = document.querySelectorAll('.alat-row');
            const noResult = document.getElementById('noSearchResult');
            const resultCount = document.getElementById('resultCount');

            function filterTable() {
                const keyword = searchInput.value.toLowerCase().trim();
                const category = categoryFilter.value.toLowerCase();
                const stock = stockFilter.value;

                let visibleCount = 0;

                rows.forEach(function (row) {
                    const name = row.dataset.name;
                    const rowCategory = row.dataset.category;
                    const rowStock = row.dataset.stock;

                    const matchName = name.includes(keyword);
                    const matchCategory = !category || rowCategory === category;
                    const matchStock = !stock || rowStock === stock;

                    if (matchName && matchCategory && matchStock) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                noResult.style.display = visibleCount === 0 ? '' : 'none';

                resultCount.textContent =
                    'Menampilkan ' + visibleCount + ' dari ' + rows.length + ' alat outdoor';
            }

            searchInput.addEventListener('input', filterTable);
            categoryFilter.addEventListener('change', filterTable);
            stockFilter.addEventListener('change', filterTable);

        });
    </script>

</body>

</html>