<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status Pesanan | OutdoorRent</title>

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

        .nav-link-custom {
            color: #647168;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .page-wrapper {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .page-heading p {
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

        .status-box {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .status-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 23px;
        }

        .status-box h5 {
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .status-box p {
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .status-menunggu {
            background: #fff8e9;
            color: #9b6b13;
        }

        .status-menunggu .status-icon {
            background: #ffedc5;
        }

        .status-disetujui {
            background: #eaf5ed;
            color: #267345;
        }

        .status-disetujui .status-icon {
            background: #d4ebda;
        }

        .status-ditolak {
            background: #fff0ef;
            color: #bd4842;
        }

        .status-ditolak .status-icon {
            background: #ffddda;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .order-number {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 5px;
        }

        .order-number strong {
            color: var(--primary);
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

        .total-box {
            background: #f3f7f1;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .total-box span {
            font-size: 14px;
            color: #66756a;
            font-weight: 600;
        }

        .total-box strong {
            color: var(--primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }

        .btn-pay {
            display: block;
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 15px;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: .2s;
        }

        .btn-pay:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-back {
            display: inline-block;
            color: var(--primary);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }

        .alert-custom {
            border: none;
            border-radius: 11px;
            font-size: 14px;
        }

        @media (max-width: 576px) {
            .page-wrapper {
                margin: 30px auto;
            }

            .card-custom {
                padding: 20px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .total-box strong {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="{{ route('home') }}" class="brand">
            <i class="bi bi-tree-fill"></i>OutdoorRent
        </a>

        <a href="{{ route('alat.index') }}" class="nav-link-custom">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Katalog
        </a>

    </div>
</nav>


<div class="page-wrapper">

    {{-- JUDUL --}}
    <div class="page-heading">
        <h1>Status Pesanan</h1>
        <p>Pantau perkembangan pesanan penyewaan peralatan outdoor kamu.</p>
    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-custom">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-custom">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- STATUS PESANAN --}}
    <div class="card-custom">

        @if($penyewaan->status === 'menunggu')

            <div class="status-box status-menunggu">
                <div class="status-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <h5>Menunggu Persetujuan Admin</h5>
                    <p>Pesanan kamu berhasil dikirim. Silakan tunggu admin memeriksa dan menyetujui pesanan.</p>
                </div>
            </div>

        @elseif($penyewaan->status === 'disetujui')

            <div class="status-box status-disetujui">
                <div class="status-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div>
                    <h5>Pesanan Berhasil Disetujui!</h5>
                    <p>Pesanan kamu sudah disetujui admin. Silakan lanjutkan ke pembayaran.</p>
                </div>
            </div>

        @elseif($penyewaan->status === 'ditolak')

            <div class="status-box status-ditolak">
                <div class="status-icon">
                    <i class="bi bi-x-circle-fill"></i>
                </div>

                <div>
                    <h5>Pesanan Ditolak</h5>
                    <p>Mohon maaf, pesanan kamu belum dapat disetujui oleh admin.</p>
                </div>
            </div>

        @else

            <div class="status-box status-menunggu">
                <div class="status-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <h5>Status Pesanan</h5>
                    <p>Status pesanan saat ini: {{ ucfirst($penyewaan->status) }}.</p>
                </div>
            </div>

        @endif


        {{-- NOMOR PESANAN --}}
        <div class="order-number">
            Nomor Pesanan:
            <strong>#{{ $penyewaan->id }}</strong>
        </div>

    </div>


    {{-- DETAIL PESANAN --}}
    <div class="card-custom">

        <h5 class="section-title">
            <i class="bi bi-receipt me-2 text-success"></i>
            Detail Penyewaan
        </h5>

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
            <span class="detail-label">Tanggal Sewa</span>
            <span class="detail-value">
                {{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y') }}
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Tanggal Kembali</span>
            <span class="detail-value">
                {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d M Y') }}
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Jumlah Alat</span>
            <span class="detail-value">{{ $penyewaan->jumlah }} unit</span>
        </div>

        <div class="total-box">
            <span>Total Penyewaan</span>

            <strong>
                Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
            </strong>
        </div>

    </div>


    {{-- AKSI PEMBAYARAN --}}
    @if($penyewaan->status === 'disetujui')

        <div class="card-custom">

            <h5 class="section-title">
                <i class="bi bi-wallet2 me-2 text-success"></i>
                Pembayaran
            </h5>

            @if($penyewaan->pembayaran)

                @if($penyewaan->pembayaran->status === 'belum_dibayar')

                    <p class="text-secondary small mb-3">
                        Pesanan telah disetujui. Silakan lakukan pembayaran untuk melanjutkan penyewaan.
                    </p>

                    <a href="{{ route('pembayaran.show', $penyewaan->pembayaran->access_token) }}"
                       class="btn-pay">
                        Bayar Sekarang
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                @elseif($penyewaan->pembayaran->status === 'menunggu_verifikasi')

                    <div class="alert alert-warning alert-custom mb-0">
                        <i class="bi bi-hourglass-split me-2"></i>
                        Pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
                    </div>

                @elseif($penyewaan->pembayaran->status === 'lunas')

                    <div class="alert alert-success alert-custom mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Pembayaran berhasil diverifikasi. Pesanan sudah lunas.
                    </div>

                @elseif($penyewaan->pembayaran->status === 'ditolak')

                    <div class="alert alert-danger alert-custom mb-0">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Pembayaran ditolak oleh admin.
                        @if($penyewaan->pembayaran->catatan_admin)
                            <br>
                            Catatan admin: {{ $penyewaan->pembayaran->catatan_admin }}
                        @endif
                    </div>

                @endif

            @else

                <div class="alert alert-info alert-custom mb-0">
                    Tagihan pembayaran sedang dipersiapkan oleh sistem.
                </div>

            @endif

        </div>

    @endif


    {{-- KEMBALI --}}
    <div class="text-center mt-4 mb-5">
        <a href="{{ route('alat.index') }}" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Katalog
        </a>
    </div>

</div>

</body>
</html>