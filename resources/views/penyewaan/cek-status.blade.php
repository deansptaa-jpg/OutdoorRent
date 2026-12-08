<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cek Status Pesanan | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #234b35;
            --primary-dark: #173b29;
            --secondary: #789477;
            --background: #f5f7f2;
            --text: #26352b;
            --muted: #7b887e;
            --border: #e8ede6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 17px 0;
        }

        .brand {
            color: var(--primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand:hover {
            color: var(--primary);
        }

        .nav-link-custom {
            color: #647168;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-link-custom:hover {
            color: var(--primary);
        }

        .main-wrapper {
            min-height: calc(100vh - 70px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        .status-card {
            width: 100%;
            max-width: 510px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 38px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(30, 60, 40, .05);
        }

        .icon-wrapper {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #edf4ec;
            color: var(--primary);
            font-size: 32px;
            margin: 0 auto 24px;
        }

        h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
            text-align: left;
        }

        .btn-main {
            display: block;
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 11px;
            padding: 15px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .btn-main:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back-link:hover {
            color: var(--secondary);
        }

        @media(max-width: 576px) {
            .status-card {
                padding: 27px 22px;
            }

            h1 {
                font-size: 22px;
            }

            .brand {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="{{ route('home') }}" class="brand">
                <i class="bi bi-tree-fill me-1"></i>OutdoorRent
            </a>

            <a href="{{ route('alat.index') }}" class="nav-link-custom">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Katalog
            </a>

        </div>
    </nav>

    <main class="main-wrapper">

        <div class="status-card">

            <div class="icon-wrapper">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <h1>Pesanan Tidak Ditemukan</h1>

            <p class="description">
                Belum ada pesanan yang tersimpan pada sesi browser ini.
                Silakan lakukan pemesanan terlebih dahulu untuk melihat status pesanan.
            </p>

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <a href="{{ route('alat.index') }}" class="btn-main">
                <i class="bi bi-grid me-2"></i>
                Lihat Katalog
            </a>

            <a href="{{ route('home') }}" class="back-link">
                Kembali ke Beranda
            </a>

        </div>

    </main>

</body>
</html>