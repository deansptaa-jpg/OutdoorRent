<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pembayaran | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #234b35;
            --primary-dark: #173b29;
            --green: #4f8060;
            --background: #f5f7f4;
            --surface: #ffffff;
            --text: #26352b;
            --muted: #89938b;
            --border: #e8ece7;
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
            width: 250px;
            height: 100vh;
            background: var(--primary-dark);
            padding: 28px 19px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 48px;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: rgba(255,255,255,.12);
            color: #b9d8bd;
            font-size: 21px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: #a6d2ad;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 13px;
            color: rgba(255,255,255,.43);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 8px;
            color: rgba(255,255,255,.7);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-menu a i {
            font-size: 17px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 17px;
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 7px 17px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--green);
            color: white;
            font-size: 16px;
        }

        .admin-info strong {
            display: block;
            color: white;
            font-size: 12px;
        }

        .admin-info span {
            color: #b5c9b9;
            font-size: 10px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 13px;
            border: 0;
            border-radius: 7px;
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.8);
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.16);
            color: white;
        }

        /* MAIN */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 68px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 12px;
            color: var(--muted);
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-info {
            text-align: right;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            color: var(--muted);
            font-size: 10px;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e8f0e8;
            color: var(--primary);
            font-size: 17px;
        }

        .content {
            padding: 32px 35px;
        }

        /* PAGE HEADER */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin: 0 0 7px;
        }

        .page-header p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #e4eee5;
            color: var(--primary);
            font-size: 24px;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            position: relative;
            padding: 19px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
        }

        .summary-card::after {
            content: '';
            position: absolute;
            width: 4px;
            height: 100%;
            top: 0;
            left: 0;
            background: var(--green);
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #edf3ed;
            color: var(--primary);
            font-size: 16px;
        }

        .summary-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            font-weight: 800;
            color: var(--text);
            line-height: 1.2;
        }

        .summary-caption {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        /* ALERT */

        .alert {
            border: none;
            border-radius: 8px;
            font-size: 12px;
        }

        /* TRANSACTION PANEL */

        .transaction-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .panel-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
        }

        .panel-heading p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .total-badge {
            padding: 7px 12px;
            border-radius: 20px;
            background: #edf3ed;
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* FILTER */

        .filter-area {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 23px;
            background: #fafcf9;
            border-bottom: 1px solid var(--border);
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            max-width: 360px;
        }

        .search-wrapper i {
            position: absolute;
            left: 12px;
            top: 11px;
            color: var(--muted);
            font-size: 14px;
        }

        .search-input,
        .status-filter {
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .search-input {
            width: 100%;
            padding: 0 12px 0 35px;
        }

        .status-filter {
            width: 190px;
            padding: 0 10px;
        }

        .search-input:focus,
        .status-filter:focus {
            border-color: #8eaf96;
            box-shadow: 0 0 0 3px rgba(44,105,78,.08);
        }

        /* TABLE */

        .table-responsive {
            padding: 0 15px;
        }

        .table {
            min-width: 1100px;
            margin: 0;
        }

        .table thead th {
            padding: 16px 11px;
            border-bottom: 1px solid var(--border);
            color: #879188;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 11px;
            border-color: #edf1ed;
            color: #536057;
            font-size: 11px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fafcf9;
        }

        .number-cell {
            color: #a0aaa2 !important;
            text-align: center;
        }

        .customer-name {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .customer-phone {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .product-name {
            color: var(--text);
            font-weight: 700;
        }

        .price {
            color: var(--primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .method-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 5px;
            background: #edf3ed;
            color: #41634a;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* STATUS */

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-waiting {
            background: #fff2df;
            color: #a66a16;
        }

        .status-paid {
            background: #e5f4e9;
            color: #276340;
        }

        .status-rejected {
            background: #fdebea;
            color: #bd4b43;
        }

        .status-unpaid {
            background: #edf0f1;
            color: #647078;
        }

        /* PROOF */

        .btn-proof {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 10px;
            border: 1px solid #dce8df;
            border-radius: 6px;
            background: #edf3ed;
            color: #315c3e;
            text-decoration: none;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-proof:hover {
            background: #dceade;
            color: var(--primary);
        }

        /* ACTION */

        .action-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 130px;
        }

        .btn-approve,
        .btn-reject {
            width: 100%;
            padding: 7px 9px;
            border: none;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-approve {
            background: #e5f4e9;
            color: #276340;
        }

        .btn-approve:hover {
            background: #cce8d4;
        }

        .btn-reject {
            background: #fff0ee;
            color: #bd4b43;
        }

        .btn-reject:hover {
            background: #fbdedb;
        }

        .reject-note {
            width: 100%;
            min-height: 52px;
            padding: 8px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fafcf9;
            font-family: inherit;
            font-size: 10px;
            resize: vertical;
        }

        .reject-note:focus {
            outline: none;
            border-color: #8eaf96;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: #a6b5a5;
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
            margin-bottom: 0;
        }

        /* FOOTER */

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 15px 23px;
            background: #fafcf9;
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

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .summary-grid {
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

            .sidebar-menu a,
            .logout-btn {
                justify-content: center;
                padding: 13px 8px;
            }

            .sidebar-menu a i,
            .logout-btn i {
                font-size: 20px;
            }

            .admin-card {
                justify-content: center;
            }

            .main-content {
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

            .page-header {
                align-items: flex-start;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .header-icon {
                width: 43px;
                height: 43px;
                font-size: 20px;
            }

            .summary-grid {
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-number {
                font-size: 23px;
            }

            .filter-area {
                align-items: stretch;
                flex-direction: column;
                padding: 15px;
            }

            .search-wrapper {
                max-width: none;
            }

            .status-filter {
                width: 100%;
            }

            .panel-heading {
                padding: 17px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 17px;
            }

            .profile-info {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="brand">

            <div class="brand-icon">
                <i class="bi bi-mountains"></i>
            </div>

            <div class="brand-name">
                OutdoorRent<span>.</span>
            </div>

        </a>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.alat.index') }}">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Alat</span>
            </a>

            <a href="{{ route('admin.penyewaan.index') }}">
                <i class="bi bi-receipt"></i>
                <span>Data Penyewaan</span>
            </a>

            <a href="{{ route('admin.pembayaran.index') }}" class="active">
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
                    <span>Pengelola Sistem</span>
                </div>

            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="logout-btn"
                    onclick="return confirm('Yakin ingin keluar dari akun admin?')">

                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar Sistem</span>

                </button>
            </form>

        </div>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="breadcrumb">

                <span>Dashboard</span>

                <i class="bi bi-chevron-right" style="font-size:9px"></i>

                <strong>Data Pembayaran</strong>

            </div>

            <div class="profile">

                <div class="profile-info">
                    <strong>Administrator</strong>
                    <span>Admin OutdoorRent</span>
                </div>

                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <section class="content">

            {{-- ALERT SUCCESS --}}
            @if (session('success'))

                <div class="alert alert-success alert-dismissible fade show mb-4">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            {{-- ALERT ERROR --}}
            @if (session('error'))

                <div class="alert alert-danger alert-dismissible fade show mb-4">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    {{ session('error') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            {{-- VALIDATION ERROR --}}
            @if ($errors->any())

                <div class="alert alert-danger mb-4">

                    <strong>Terjadi kesalahan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            {{-- PAGE HEADER --}}
            <div class="page-header">

                <div>
                    <h1>Data Pembayaran</h1>

                    <p>
                        Kelola transaksi dan verifikasi pembayaran penyewaan pelanggan.
                    </p>
                </div>

                <div class="header-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

            </div>


            {{-- STATISTICS --}}
            @php
                $totalPembayaran = $pembayarans->count();

                $menungguVerifikasi = $pembayarans->where(
                    'status',
                    'menunggu_verifikasi'
                )->count();

                $totalLunas = $pembayarans->where(
                    'status',
                    'lunas'
                )->count();

                $totalDitolak = $pembayarans->where(
                    'status',
                    'ditolak'
                )->count();
            @endphp


            <div class="summary-grid">

                <div class="summary-card">

                    <div class="summary-top">
                        <span class="summary-label">Total Transaksi</span>

                        <div class="summary-icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>

                    <div class="summary-number">
                        {{ $totalPembayaran }}
                    </div>

                    <div class="summary-caption">
                        Seluruh data pembayaran
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-top">
                        <span class="summary-label">Menunggu Verifikasi</span>

                        <div class="summary-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>

                    <div class="summary-number">
                        {{ $menungguVerifikasi }}
                    </div>

                    <div class="summary-caption">
                        Perlu diperiksa oleh admin
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-top">
                        <span class="summary-label">Pembayaran Lunas</span>

                        <div class="summary-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>

                    <div class="summary-number">
                        {{ $totalLunas }}
                    </div>

                    <div class="summary-caption">
                        Berhasil diverifikasi
                    </div>

                </div>


                <div class="summary-card">

                    <div class="summary-top">
                        <span class="summary-label">Pembayaran Ditolak</span>

                        <div class="summary-icon">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>

                    <div class="summary-number">
                        {{ $totalDitolak }}
                    </div>

                    <div class="summary-caption">
                        Transaksi yang ditolak
                    </div>

                </div>

            </div>


            {{-- TRANSACTION PANEL --}}
            <section class="transaction-panel">

                <div class="panel-heading">

                    <div>
                        <h5>Riwayat Transaksi</h5>

                        <p>
                            Informasi pembayaran dari seluruh pesanan pelanggan.
                        </p>
                    </div>

                    <div class="total-badge">
                        <i class="bi bi-credit-card me-1"></i>
                        {{ $totalPembayaran }} Transaksi
                    </div>

                </div>


                {{-- FILTER --}}
                <div class="filter-area">

                    <div class="search-wrapper">

                        <i class="bi bi-search"></i>

                        <input type="text"
                            id="searchInput"
                            class="search-input"
                            placeholder="Cari nama penyewa atau alat...">

                    </div>

                    <select class="status-filter" id="statusFilter">

                        <option value="">Semua Status</option>

                        <option value="belum_dibayar">
                            Belum Dibayar
                        </option>

                        <option value="menunggu_verifikasi">
                            Menunggu Verifikasi
                        </option>

                        <option value="lunas">
                            Lunas
                        </option>

                        <option value="ditolak">
                            Ditolak
                        </option>

                    </select>

                </div>


                {{-- TABLE --}}
                <div class="table-responsive">

                    <table class="table" id="pembayaranTable">

                        <thead>

                            <tr>
                                <th class="text-center">No.</th>
                                <th>Nama Penyewa</th>
                                <th>Alat Disewa</th>
                                <th>Jumlah Bayar</th>
                                <th>Metode</th>
                                <th>Bukti Pembayaran</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($pembayarans as $pembayaran)

                                @php
                                    $penyewaan = $pembayaran->penyewaan;
                                    $alat = $penyewaan?->alat;

                                    $status = $pembayaran->status;

                                    $namaPenyewa = $penyewaan?->nama_penyewa ?? '-';
                                    $namaAlat = $alat?->nama_alat ?? '-';

                                    $namaStatus = match ($status) {
                                        'belum_dibayar' => 'Belum Dibayar',
                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                        'lunas' => 'Lunas',
                                        'ditolak' => 'Ditolak',
                                        default => ucfirst(str_replace('_', ' ', $status)),
                                    };

                                    $kelasStatus = match ($status) {
                                        'belum_dibayar' => 'status-unpaid',
                                        'menunggu_verifikasi' => 'status-waiting',
                                        'lunas' => 'status-paid',
                                        'ditolak' => 'status-rejected',
                                        default => 'status-unpaid',
                                    };
                                @endphp


                                <tr class="payment-row"
                                    data-name="{{ strtolower($namaPenyewa . ' ' . $namaAlat) }}"
                                    data-status="{{ $status }}">

                                    <td class="number-cell">
                                        {{ $loop->iteration }}
                                    </td>


                                    <td>

                                        <span class="customer-name">
                                            {{ $namaPenyewa }}
                                        </span>

                                        <span class="customer-phone">
                                            <i class="bi bi-telephone me-1"></i>
                                            {{ $penyewaan?->no_hp ?? '-' }}
                                        </span>

                                    </td>


                                    <td>
                                        <span class="product-name">
                                            {{ $namaAlat }}
                                        </span>
                                    </td>


                                    <td>
                                        <span class="price">
                                            Rp{{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                                        </span>
                                    </td>


                                    <td>

                                        @if ($pembayaran->metode_pembayaran)

                                            <span class="method-badge">
                                                {{ ucwords(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}
                                            </span>

                                        @else
                                            -
                                        @endif

                                    </td>


                                    <td>

                                        @if ($pembayaran->bukti_pembayaran)

                                            <a href="{{ route('admin.pembayaran.bukti', $pembayaran->id) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn-proof">

                                                <i class="bi bi-image"></i>
                                                Lihat Bukti

                                            </a>

                                        @else

                                            <span class="text-muted">
                                                Tidak ada
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        @if ($pembayaran->tanggal_bayar)
                                            {{ $pembayaran->tanggal_bayar->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    <td>

                                        <span class="status-badge {{ $kelasStatus }}">
                                            {{ $namaStatus }}
                                        </span>

                                    </td>


                                    <td>
                                        {{ $pembayaran->catatan_admin ?? '-' }}
                                    </td>


                                    {{-- ACTION --}}
                                    <td>

                                        @if ($status === 'menunggu_verifikasi')

                                            <div class="action-group">

                                                {{-- SETUJUI --}}
                                                <form
                                                    action="{{ route('admin.pembayaran.setujui', $pembayaran->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn-approve">

                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Setujui Pembayaran

                                                    </button>

                                                </form>


                                                {{-- TOLAK --}}
                                                <form
                                                    action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <textarea
                                                        name="catatan_admin"
                                                        class="reject-note mb-1"
                                                        placeholder="Alasan penolakan..."
                                                        required></textarea>

                                                    <button type="submit" class="btn-reject">

                                                        <i class="bi bi-x-circle me-1"></i>
                                                        Tolak Pembayaran

                                                    </button>

                                                </form>

                                            </div>

                                        @else

                                            <span class="text-muted">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Selesai diproses
                                            </span>

                                        @endif

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="10" class="empty-state">

                                        <i class="bi bi-wallet2"></i>

                                        <h6>Belum Ada Transaksi Pembayaran</h6>

                                        <p>
                                            Data pembayaran pelanggan akan muncul di halaman ini.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse


                            {{-- SEARCH EMPTY STATE --}}
                            <tr id="noSearchResult" style="display:none">

                                <td colspan="10" class="empty-state">

                                    <i class="bi bi-search"></i>

                                    <h6>Data Tidak Ditemukan</h6>

                                    <p>
                                        Coba gunakan kata kunci atau status yang berbeda.
                                    </p>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                {{-- TABLE FOOTER --}}
                <div class="table-footer">

                    <span id="resultCount">
                        Menampilkan {{ $totalPembayaran }} dari {{ $totalPembayaran }} transaksi
                    </span>

                    <span>
                        <i class="bi bi-shield-check me-1"></i>
                        Data transaksi OutdoorRent
                    </span>

                </div>

            </section>


            {{-- FOOTER --}}
            <footer class="page-footer">

                © {{ date('Y') }} OutdoorRent.
                Sistem Informasi Penyewaan Peralatan Outdoor.

            </footer>

        </section>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const rows = document.querySelectorAll('.payment-row');
            const noResult = document.getElementById('noSearchResult');
            const resultCount = document.getElementById('resultCount');

            function filterTable() {

                const keyword = searchInput.value.toLowerCase().trim();
                const status = statusFilter.value;

                let visibleCount = 0;

                rows.forEach(function (row) {

                    const name = row.dataset.name;
                    const rowStatus = row.dataset.status;

                    const matchName = name.includes(keyword);
                    const matchStatus = !status || rowStatus === status;

                    if (matchName && matchStatus) {

                        row.style.display = '';
                        visibleCount++;

                    } else {

                        row.style.display = 'none';

                    }

                });

                noResult.style.display = visibleCount === 0 ? '' : 'none';

                resultCount.textContent =
                    'Menampilkan ' + visibleCount +
                    ' dari ' + rows.length + ' transaksi';

            }

            searchInput.addEventListener('input', filterTable);

            statusFilter.addEventListener('change', filterTable);

        });
    </script>

</body>
</html>