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
            height: 100vh;
            background: var(--primary);
            padding: 15px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow: hidden;
        }

        /* LOGO */
        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            padding: 0;
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
            text-align: center;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 100%;
            max-width: 125px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo svg {
            width: 100%;
            height: 100%;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
            color: #ffffff;
        }

        .brand-name span {
            color: #38d66b;
        }

        .brand-tagline {
            color: rgba(255,255,255,.75);
            font-size: 9px;
            font-style: italic;
            margin-top: 1px;
        }

        /* MENU */
        .menu-label {
            padding: 0 12px;
            margin: 10px 0 7px;
            color: rgba(255,255,255,.45);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 9px 14px;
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

        /* ADMIN DAN LOGOUT */
        .sidebar-bottom {
            margin-top: auto;
            padding: 10px 10px 3px;
            border-top: 1px solid rgba(255,255,255,.13);
            flex-shrink: 0;
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 5px 10px;
        }

        .admin-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--secondary);
            color: white;
            font-size: 16px;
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
            padding: 10px 12px;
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
                padding: 15px 9px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-name,
            .brand-tagline,
            .menu-label,
            .sidebar-menu a span,
            .admin-info,
            .logout-btn span {
                display: none;
            }

            .brand-logo {
                max-width: 50px;
                height: 40px;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 11px 8px;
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

        /* PRINT */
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

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- LOGO OUTDOORRENT -->
        <a href="{{ route('home') }}" class="brand">

            <div class="brand-logo">
                <svg viewBox="0 0 220 100" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 82 L65 25 L88 51 L125 5 L190 78"
                        fill="none"
                        stroke="#ffffff"
                        stroke-width="5"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>

                    <path d="M49 43 L65 25 L77 39 L68 35 L65 30 L59 38 Z"
                        fill="#38d66b"/>

                    <path d="M108 28 L125 5 L143 30 L130 21 L125 13 L119 22 Z"
                        fill="#38d66b"/>

                    <path d="M155 40 L170 58 L190 78"
                        fill="none"
                        stroke="#ffffff"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <path d="M20 83 Q105 65 202 83"
                        fill="none"
                        stroke="#38d66b"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <path d="M35 76 L35 57 L45 67 L45 76 Z"
                        fill="#ffffff"/>

                    <path d="M30 67 L40 49 L50 67 Z"
                        fill="#ffffff"/>
                </svg>
            </div>

            <div class="brand-name">
                Outdoor<span>Rent</span>
            </div>

            <div class="brand-tagline">
                Explore More, Rent Better
            </div>

        </a>

        <!-- DASHBOARD -->
        <div class="menu-label">Dashboard</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

        </nav>

        <!-- MANAJEMEN OPERASIONAL -->
        <div class="menu-label">Manajemen Operasional</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.alat.index') }}"
                class="{{ request()->routeIs('admin.alat.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Manajemen Peralatan</span>
            </a>

            <a href="{{ route('admin.penyewaan.index') }}"
                class="{{ request()->routeIs('admin.penyewaan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Transaksi Penyewaan</span>
            </a>

            <a href="{{ route('admin.pengembalian.index') }}"
                class="{{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-left"></i>
                <span>Pengembalian Peralatan</span>
            </a>

        </nav>

        <!-- MANAJEMEN KEUANGAN -->
        <div class="menu-label">Manajemen Keuangan</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.pembayaran.index') }}"
                class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Transaksi Pembayaran</span>
            </a>

            <a href="{{ route('admin.pengeluaran.index') }}"
                class="{{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i>
                <span>Manajemen Pengeluaran</span>
            </a>

            <a href="{{ route('admin.laporan-keuangan.index') }}"
                class="{{ request()->routeIs('admin.laporan-keuangan.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Laporan Keuangan</span>
            </a>

        </nav>

        <!-- LAINNYA -->
        <div class="menu-label">Lainnya</div>

        <nav class="sidebar-menu">

            <a href="{{ route('alat.index') }}">
                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>

        </nav>

        <!-- ADMIN DAN LOGOUT -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>