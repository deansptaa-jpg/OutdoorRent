<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin | OutdoorRent')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #012d1d;
            --primary-light: #1b4332;
            --secondary: #2c694e;
            --background: #eef5ee;
            --surface: #ffffff;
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
            background: rgba(255,255,255,.12);
            color: #b1d8bd;
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name span {
            color: #95d4b3;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: rgba(255,255,255,.45);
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
            color: rgba(255,255,255,.68);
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
            border-top: 1px solid rgba(255,255,255,.13);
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
            background: rgba(255,255,255,.09);
            color: white;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.17);
        }

        /* MAIN */
        .main-wrapper {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 999;
            height: 68px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            background: white;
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

        /* RESPONSIVE */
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

            .admin-card,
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

            .top-profile-info {
                display: none;
            }
        }

        @media print {
            .sidebar,
            .topbar {
                display: none !important;
            }

            .main-wrapper {
                margin: 0;
            }

            .content {
                padding: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR BERSAMA -->
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="brand">
            <div class="brand-icon">
                <i class="bi bi-mountains"></i>
            </div>

            <div class="brand-name">
                OutdoorRent<span>.</span>
            </div>
        </a>

        <div class="menu-label">Navigasi Utama</div>

        <nav class="sidebar-menu">

            <!-- KELOLA ALAT -->
            <a href="{{ route('admin.alat.index') }}"
                class="{{ request()->routeIs('admin.alat.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Alat</span>
            </a>

            <!-- DATA PENYEWAAN -->
            <a href="{{ route('admin.penyewaan.index') }}"
                class="{{ request()->routeIs('admin.penyewaan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Data Penyewaan</span>
            </a>

            <!-- DATA PEMBAYARAN -->
            <a href="{{ route('admin.pembayaran.index') }}"
                class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Data Pembayaran</span>
            </a>

            <!-- DATA PENGELUARAN -->
            <a href="{{ route('admin.pengeluaran.index') }}"
                class="{{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i>
                <span>Data Pengeluaran</span>
            </a>

            <!-- LAPORAN KEUANGAN -->
            <a href="{{ route('admin.laporan-keuangan.index') }}"
                class="{{ request()->routeIs('admin.laporan-keuangan.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Laporan Keuangan</span>
            </a>

            <!-- KATALOG -->
            <a href="{{ route('alat.index') }}">
                <i class="bi bi-shop"></i>
                <span>Lihat Katalog</span>
            </a>

        </nav>

        <!-- ADMIN & LOGOUT -->
        <div class="sidebar-bottom">

            <div class="admin-card">
                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="admin-info">
                    <strong>Administrator</strong>
                    <span>Online</span>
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

    <!-- AREA UTAMA -->
    <div class="main-wrapper">

        <header class="topbar">

            <div class="breadcrumb-text">
                <span>Console</span>
                <i class="bi bi-chevron-right"></i>
                <strong>@yield('breadcrumb', 'Dashboard')</strong>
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

        <!-- KONTEN HALAMAN -->
        <main class="content">
            @yield('content')
        </main>

    </div>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT HALAMAN -->
    @stack('scripts')

</body>
</html>