<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Informasi Pengambilan | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #234b35;
            --primary-dark: #173b29;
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

        .brand i {
            margin-right: 7px;
        }

        .page-wrapper {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .card-custom {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 27px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(30, 60, 40, .035);
        }

        .success-box {
            background: #eaf5ed;
            border-radius: 14px;
            padding: 23px;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 25px;
            color: #267345;
        }

        .success-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            background: #d4ebda;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .success-box h5 {
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .success-box p {
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f2ee;
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--muted);
        }

        .detail-value {
            font-weight: 700;
            text-align: right;
        }

        .badge-paid {
            background: #eaf5ed;
            color: #267345;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
        }

        .location-box {
            background: #f3f7f1;
            padding: 22px;
            border-radius: 14px;
        }

        .location-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dcebdc;
            color: var(--primary);
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .location-box h5 {
            font-size: 16px;
            font-weight: 800;
        }

        .location-box p {
            color: #68766b;
            font-size: 14px;
            line-height: 1.7;
        }

        .btn-map {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-map:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .notice-box {
            border: 1px solid #f0e4c5;
            background: #fffaf0;
            color: #8a6a27;
            padding: 17px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.7;
        }

        .thankyou-box {
            text-align: center;
            padding: 30px 20px;
            background: #eaf5ed;
            border-radius: 15px;
        }

        .thankyou-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #d4ebda;
            color: var(--primary);
            border-radius: 50%;
            font-size: 23px;
        }

        .thankyou-box h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .thankyou-box p {
            color: #68766b;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .btn-back {
            display: inline-block;
            color: var(--primary);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-print {
            display: inline-block;
            background: #fff;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 10px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        @media print {
            body {
                background: #fff;
            }

            .navbar,
            .no-print,
            .btn-map {
                display: none !important;
            }

            .page-wrapper {
                margin: 10px auto;
            }

            .card-custom {
                box-shadow: none;
                break-inside: avoid;
            }
        }

        @media (max-width: 576px) {
            .page-wrapper {
                margin: 30px auto;
            }

            .card-custom {
                padding: 20px;
            }

            .heading h1 {
                font-size: 23px;
            }

            .detail-row {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar no-print">
        <div class="container">
            <a href="{{ route('home') }}" class="brand">
                <i class="bi bi-tree-fill"></i>OutdoorRent
            </a>
        </div>
    </nav>

    <div class="page-wrapper">

        {{-- JUDUL --}}
        <div class="heading mb-4">
            <h1>Informasi Pengambilan</h1>
            <p>Pembayaran berhasil diverifikasi. Berikut informasi pengambilan peralatan kamu.</p>
        </div>

        {{-- DETAIL PESANAN --}}
        <div class="card-custom">

            <div class="success-box">
                <div class="success-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div>
                    <h5>Pembayaran Berhasil!</h5>
                    <p>Pembayaran kamu sudah disetujui admin. Silakan datang ke lokasi untuk mengambil peralatan.</p>
                </div>
            </div>

            <h5 class="section-title">Detail Pesanan</h5>

            <div class="detail-row">
                <span class="detail-label">Nomor Pesanan</span>
                <span class="detail-value">#{{ $penyewaan->id }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nama Penyewa</span>
                <span class="detail-value">{{ $penyewaan->nama_penyewa }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nomor HP</span>
                <span class="detail-value">{{ $penyewaan->no_hp }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nama Alat</span>
                <span class="detail-value">
                    {{ $penyewaan->alat->nama_alat ?? $penyewaan->alat->nama ?? 'Peralatan Outdoor' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jumlah Alat</span>
                <span class="detail-value">{{ $penyewaan->jumlah }} unit</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Pengambilan</span>
                <span class="detail-value">
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Pengembalian</span>
                <span class="detail-value">
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d M Y') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Metode Pembayaran</span>
                <span class="detail-value">
                    {{ strtoupper($penyewaan->pembayaran->metode_pembayaran ?? '-') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status Pembayaran</span>
                <span class="detail-value">
                    <span class="badge-paid">
                        <i class="bi bi-check-circle-fill me-1"></i> LUNAS
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Total Pembayaran</span>
                <span class="detail-value text-success">
                    Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                </span>
            </div>

        </div>

        {{-- LOKASI PENGAMBILAN --}}
        <div class="card-custom">

            <h5 class="section-title">
                <i class="bi bi-geo-alt-fill text-success me-2"></i>
                Lokasi Pengambilan
            </h5>

            <div class="location-box">

                <div class="location-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <h5>OutdoorRent</h5>

                <p>
                    Area Pakansari, Cibinong,<br>
                    Kabupaten Bogor, Jawa Barat,<br>
                    Indonesia.
                </p>

                <small class="text-muted d-block mb-3">
                    Peta menunjukkan area Pakansari, bukan alamat toko yang spesifik.
                </small>

                <a href="https://www.google.com/maps/search/?api=1&query=Pakansari%2C+Cibinong%2C+Kabupaten+Bogor%2C+Jawa+Barat"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-map">

                    <i class="bi bi-map me-2"></i>
                    Buka Google Maps

                </a>

            </div>

        </div>

        {{-- PETUNJUK PENGAMBILAN --}}
        <div class="card-custom">

            <h5 class="section-title">
                <i class="bi bi-info-circle-fill text-success me-2"></i>
                Petunjuk Pengambilan
            </h5>

            <div class="notice-box">

                <i class="bi bi-exclamation-circle-fill me-2"></i>

                Pengambilan peralatan dilakukan secara langsung di lokasi OutdoorRent.
                Harap datang sesuai tanggal pengambilan yang telah ditentukan.
                Tunjukkan nomor pesanan kepada petugas saat mengambil peralatan.

            </div>

        </div>

        {{-- UCAPAN TERIMA KASIH --}}
        <div class="card-custom">

            <div class="thankyou-box">

                <div class="thankyou-icon">
                    <i class="bi bi-heart-fill"></i>
                </div>

                <h5>Terima Kasih Telah Memilih OutdoorRent!</h5>

                <p>
                    Terima kasih telah mempercayakan kebutuhan perlengkapan outdoor kamu kepada kami.
                    Semoga peralatan yang disewa dapat menemani perjalanan dan petualangan kamu.

                    <br>

                    <strong>
                        Selamat menikmati petualangan dan sampai jumpa kembali!
                    </strong>
                </p>

            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="text-center mt-4 mb-5 no-print">

            <button onclick="window.print()" class="btn-print me-2">
                <i class="bi bi-printer me-1"></i>
                Cetak Informasi
            </button>

            <a href="{{ route('home') }}" class="btn-back ms-2">
                <i class="bi bi-house-door me-1"></i>
                Kembali ke Beranda
            </a>

        </div>

    </div>

</body>
</html>