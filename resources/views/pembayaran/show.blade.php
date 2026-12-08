<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @php
        $penyewaan = $pembayaran->penyewaan;
        $alat = $penyewaan->alat;

        $status = $pembayaran->status;

        $tanggalSewa = \Carbon\Carbon::parse($penyewaan->tanggal_sewa);
        $tanggalKembali = \Carbon\Carbon::parse($penyewaan->tanggal_kembali);

        $lamaSewa = max(1, $tanggalSewa->diffInDays($tanggalKembali));
    @endphp

    <style>
        :root {
            --green: #234b35;
            --green-dark: #173b29;
            --green-light: #edf4ec;
            --background: #f7f8f5;
            --text: #26352b;
            --muted: #858f87;
            --border: #e9ede7;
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

        h1, h2, h3, h4, h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 17px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--green);
            text-decoration: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: var(--green);
            border-radius: 11px;
            font-size: 19px;
        }

        .back-link {
            text-decoration: none;
            color: #68766b;
            font-size: 13px;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--green);
        }

        .main-container {
            max-width: 1120px;
            margin: auto;
            padding: 45px 20px 75px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--green-dark);
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .breadcrumb-text {
            color: #89948b;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .breadcrumb-text span {
            color: var(--green);
            font-weight: 700;
        }

        .payment-layout {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            gap: 25px;
            align-items: start;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            box-shadow: 0 4px 18px rgba(30, 60, 40, 0.035);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            background: var(--green-light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 19px;
        }

        .section-title h5 {
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .section-title p {
            color: var(--muted);
            font-size: 12px;
            margin: 4px 0 0;
        }

        .order-number {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 15px;
            background: #f8faf7;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .order-number span {
            font-size: 12px;
            color: var(--muted);
        }

        .order-number strong {
            font-size: 13px;
            color: var(--green);
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
        }

        .product-image {
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            background: var(--green-light);
            color: var(--green);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .product-info h6 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .product-info p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .detail-list {
            padding-top: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .detail-item span {
            color: var(--muted);
        }

        .detail-item strong {
            text-align: right;
            font-weight: 600;
        }

        .total-container {
            margin-top: 23px;
            padding: 19px;
            border-radius: 12px;
            background: #f0f6ee;
            border: 1px solid #e1ebde;
        }

        .total-container span {
            display: block;
            font-size: 12px;
            color: #708172;
            margin-bottom: 7px;
        }

        .total-container h3 {
            color: var(--green);
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .payment-method:hover {
            border-color: #9bb49a;
        }

        .payment-method:has(input:checked) {
            border: 1.5px solid var(--green);
            background: #f7faf6;
        }

        .payment-method input {
            accent-color: var(--green);
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .method-icon {
            width: 42px;
            height: 42px;
            background: var(--green-light);
            color: var(--green);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .method-description strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
        }

        .method-description small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .qris-container {
            margin-top: 20px;
            padding: 23px 15px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #f8faf7;
            text-align: center;
        }

        .qris-logo {
            display: inline-block;
            padding: 7px 18px;
            background: #fff;
            border: 1px solid #e5e9e3;
            border-radius: 7px;
            color: #234b35;
            font-weight: 800;
            font-size: 17px;
            margin-bottom: 15px;
        }

        .qris-code {
            display: inline-flex;
            padding: 12px;
            background: white;
            border: 1px solid #e4e9e2;
            border-radius: 10px;
            justify-content: center;
            min-width: 214px;
            min-height: 214px;
        }

        .qris-code img {
            display: block;
            max-width: 190px;
            max-height: 190px;
        }

        .qris-total {
            color: var(--green);
            font-size: 24px;
            font-weight: 800;
            margin-top: 13px;
        }

        .qris-note {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.7;
        }

        .upload-container {
            margin-top: 20px;
        }

        .upload-container label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .upload-box {
            padding: 22px 15px;
            border: 1.5px dashed #cbd8c9;
            background: #fafcf9;
            border-radius: 12px;
            text-align: center;
        }

        .upload-box i {
            display: block;
            color: var(--green);
            font-size: 29px;
            margin-bottom: 8px;
        }

        .upload-box p {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 13px;
        }

        .upload-box input {
            font-size: 12px;
        }

        .cash-information {
            background: #f3f7f1;
            color: #536a55;
            border-radius: 10px;
            padding: 17px;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 20px;
        }

        .btn-payment {
            width: 100%;
            padding: 14px;
            background: var(--green);
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 22px;
            transition: .2s;
        }

        .btn-payment:hover {
            background: var(--green-dark);
            color: white;
        }

        .security-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 13px;
        }

        .status-content {
            text-align: center;
            padding: 35px 15px;
        }

        .status-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
        }

        .status-content h4 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .status-content p {
            font-size: 13px;
            line-height: 1.7;
            color: var(--muted);
            margin: 0;
        }

        .pending {
            background: #fff4df;
            color: #bd831e;
        }

        .success {
            background: #e8f5eb;
            color: #29844a;
        }

        .rejected {
            background: #fff0ef;
            color: #c24136;
        }

        .rejection-note {
            text-align: left;
            padding: 14px;
            margin-top: 20px;
            border-radius: 10px;
            background: #fff7f6;
            border: 1px solid #f2d8d5;
            color: #a33c34;
            font-size: 12px;
        }

        .alert {
            font-size: 13px;
            border: none;
            border-radius: 10px;
        }

        footer {
            background: white;
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 22px 15px;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 30px 15px 50px;
            }

            .payment-layout {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .content-card {
                padding: 20px;
            }

            .brand {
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
            <div class="brand-icon">
                <i class="bi bi-tree-fill"></i>
            </div>
            OutdoorRent
        </a>

        <a href="{{ route('alat.index') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Katalog
        </a>

    </div>
</nav>


<main class="main-container">

    <div class="breadcrumb-text">
        Beranda / Katalog / <span>Pembayaran</span>
    </div>

    <div class="page-heading">
        <h1>Selesaikan Pembayaran</h1>
        <p>Periksa pesanan dan pilih metode pembayaran untuk melanjutkan penyewaan.</p>
    </div>


    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    <div class="payment-layout">

        {{-- RINGKASAN PESANAN --}}
        <div class="content-card">

            <div class="section-title">
                <div class="section-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <h5>Ringkasan Pesanan</h5>
                    <p>Informasi detail penyewaan Anda</p>
                </div>
            </div>

            <div class="order-number">
                <span>Nomor Pesanan</span>
                <strong>#{{ $penyewaan->id }}</strong>
            </div>

            <div class="product-info">
                <div class="product-image">
                    <i class="bi bi-backpack"></i>
                </div>

                <div>
                    <h6>{{ $alat->nama_alat ?? $alat->nama ?? 'Peralatan Outdoor' }}</h6>
                    <p>Produk penyewaan OutdoorRent</p>
                </div>
            </div>

            <div class="detail-list">

                <div class="detail-item">
                    <span>Nama Penyewa</span>
                    <strong>{{ $penyewaan->nama_penyewa }}</strong>
                </div>

                <div class="detail-item">
                    <span>Nomor HP</span>
                    <strong>{{ $penyewaan->no_hp }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Sewa</span>
                    <strong>{{ $tanggalSewa->format('d M Y') }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Kembali</span>
                    <strong>{{ $tanggalKembali->format('d M Y') }}</strong>
                </div>

                <div class="detail-item">
                    <span>Lama Penyewaan</span>
                    <strong>{{ $lamaSewa }} Hari</strong>
                </div>

                <div class="detail-item">
                    <span>Jumlah Alat</span>
                    <strong>{{ $penyewaan->jumlah }} Unit</strong>
                </div>

            </div>

            <div class="total-container">
                <span>Total yang harus dibayar</span>

                <h3>
                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                </h3>
            </div>

        </div>


        {{-- PEMBAYARAN --}}
        <div class="content-card">

            <div class="section-title">
                <div class="section-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <h5>Pembayaran</h5>
                    <p>Pilih metode pembayaran Anda</p>
                </div>
            </div>


            {{-- BELUM DIBAYAR --}}
            @if($status == 'belum_dibayar')

                <form action="{{ route('pembayaran.store', $pembayaran->access_token) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    {{-- PILIHAN QRIS --}}
                    <label class="payment-method">

                        <input type="radio"
                               name="metode_pembayaran"
                               value="qris"
                               checked
                               required>

                        <div class="method-icon">
                            <i class="bi bi-qr-code"></i>
                        </div>

                        <div class="method-description">
                            <strong>QRIS</strong>
                            <small>Simulasi pembayaran menggunakan QR Code</small>
                        </div>

                    </label>


                    {{-- PILIHAN TUNAI --}}
                    <label class="payment-method">

                        <input type="radio"
                               name="metode_pembayaran"
                               value="tunai"
                               required>

                        <div class="method-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>

                        <div class="method-description">
                            <strong>Pembayaran Tunai</strong>
                            <small>Bayar langsung kepada petugas OutdoorRent</small>
                        </div>

                    </label>


                    {{-- QRIS --}}
                    <div id="qrisSection">

                        <div class="qris-container">

                            <div class="qris-logo">
                                <i class="bi bi-qr-code me-1"></i>
                                QRIS
                            </div>

                            <h5 class="fw-bold mb-1">OutdoorRent</h5>

                            <p class="text-muted small mb-3">
                                QRIS Simulasi Pembayaran
                            </p>

                            <div class="qris-code">
                                <div id="qrisCode"></div>
                            </div>

                            <div class="qris-total">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </div>

                            <p class="qris-note mt-2 mb-0">
                                QR Code ini hanya untuk keperluan simulasi proyek UAS.
                                Tidak dapat digunakan untuk transaksi uang sungguhan.
                            </p>

                        </div>


                        <div class="alert alert-info mt-3">
                            <strong>Petunjuk Pembayaran</strong>

                            <ol class="mb-0 mt-2 ps-3">
                                <li>Tampilkan QR Code simulasi.</li>
                                <li>Ikuti proses simulasi pembayaran.</li>
                                <li>Siapkan screenshot bukti simulasi.</li>
                                <li>Unggah bukti pembayaran pada formulir di bawah.</li>
                                <li>Kirim konfirmasi dan tunggu verifikasi admin.</li>
                            </ol>
                        </div>


                        {{-- UPLOAD BUKTI QRIS --}}
                        <div class="upload-container">

                            <label for="bukti_pembayaran">
                                Bukti Pembayaran QRIS
                                <span class="text-danger">*</span>
                            </label>

                            <div class="upload-box">

                                <i class="bi bi-cloud-arrow-up"></i>

                                <p>
                                    Upload screenshot bukti pembayaran.
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </p>

                                <input
                                    type="file"
                                    name="bukti_pembayaran"
                                    id="bukti_pembayaran"
                                    class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png"
                                >

                            </div>

                        </div>

                    </div>


                    {{-- TUNAI --}}
                    <div id="cashSection" class="cash-information" style="display:none;">

                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Informasi Pembayaran Tunai
                        </h6>

                        Pembayaran tunai dilakukan secara langsung kepada petugas OutdoorRent.

                        <hr>

                        <strong>Lokasi Pembayaran:</strong>

                        <p class="mb-2">
                            Pakansari, Kecamatan Cibinong,
                            Kabupaten Bogor, Jawa Barat.
                        </p>

                        <strong>Total Pembayaran:</strong>

                        <h5 class="fw-bold mt-1 mb-0">
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </h5>

                        <hr>

                        <small>
                            Setelah mengirim konfirmasi, silakan datang ke lokasi
                            dan lakukan pembayaran kepada petugas. Admin akan
                            memverifikasi pembayaran setelah menerima uang.
                        </small>

                    </div>


                    <button type="submit" class="btn btn-payment">
                        Kirim Konfirmasi Pembayaran
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                    <div class="security-note">
                        <i class="bi bi-shield-check me-1"></i>
                        Pastikan informasi pembayaran sudah benar.
                    </div>

                </form>


            {{-- MENUNGGU VERIFIKASI --}}
            @elseif($status == 'menunggu_verifikasi')

                <div class="status-content">

                    <div class="status-icon pending">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <h4>Menunggu Verifikasi</h4>

                    <p>
                        Konfirmasi pembayaran Anda sudah diterima.
                        Admin OutdoorRent sedang memeriksa pembayaran tersebut.
                    </p>

                    <div class="mt-4 p-3 rounded-3 text-start"
                         style="background:#f8faf7;">

                        <small class="text-muted">Metode Pembayaran</small>

                        <div class="fw-bold mt-1">
                            {{ $pembayaran->metode_pembayaran == 'qris' ? 'QRIS' : 'Tunai' }}
                        </div>

                        @if($pembayaran->metode_pembayaran == 'qris')
                            <small class="text-muted d-block mt-2">
                                Bukti pembayaran telah dikirim untuk diperiksa admin.
                            </small>
                        @else
                            <small class="text-muted d-block mt-2">
                                Silakan lakukan pembayaran langsung kepada petugas OutdoorRent.
                            </small>
                        @endif

                    </div>

                </div>


            {{-- LUNAS --}}
            @elseif($status == 'lunas')

                <div class="status-content">

                    <div class="status-icon success">
                        <i class="bi bi-check-lg"></i>
                    </div>

                    <h4>Pembayaran Berhasil</h4>

                    <p>
                        Pembayaran Anda telah dikonfirmasi oleh admin.
                        Terima kasih telah menggunakan layanan OutdoorRent.
                    </p>

                </div>


            {{-- DITOLAK --}}
            @elseif($status == 'ditolak')

                <div class="status-content">

                    <div class="status-icon rejected">
                        <i class="bi bi-x-lg"></i>
                    </div>

                    <h4>Pembayaran Ditolak</h4>

                    <p>
                        Pembayaran belum dapat diverifikasi.
                        Silakan hubungi admin OutdoorRent untuk informasi lebih lanjut.
                    </p>

                    @if($pembayaran->catatan_admin)

                        <div class="rejection-note">
                            <strong>Catatan Admin</strong>

                            <p class="mb-0 mt-2">
                                {{ $pembayaran->catatan_admin }}
                            </p>
                        </div>

                    @endif

                </div>

            @endif

        </div>

    </div>

</main>


<footer>
    &copy; {{ date('Y') }} OutdoorRent. All rights reserved.
</footer>


{{-- LIBRARY QR CODE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>


{{-- SCRIPT PEMBAYARAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const methods = document.querySelectorAll(
        'input[name="metode_pembayaran"]'
    );

    const qrisSection = document.getElementById('qrisSection');
    const cashSection = document.getElementById('cashSection');

    const proofInput = document.getElementById('bukti_pembayaran');

    function updatePayment() {

        const selected = document.querySelector(
            'input[name="metode_pembayaran"]:checked'
        );

        if (!selected) return;

        if (selected.value === 'qris') {

            qrisSection.style.display = 'block';
            cashSection.style.display = 'none';

            proofInput.required = true;

        } else {

            qrisSection.style.display = 'none';
            cashSection.style.display = 'block';

            proofInput.required = false;
            proofInput.value = '';

        }
    }

    methods.forEach(function (method) {
        method.addEventListener('change', updatePayment);
    });

    updatePayment();


    // MEMBUAT QR CODE SIMULASI
    const qrisCode = document.getElementById('qrisCode');

    if (qrisCode) {

        const orderId = {{ (int) $penyewaan->id }};
        const amount = {{ (int) $pembayaran->jumlah_bayar }};

        new QRCode(qrisCode, {
            text: 'SIMULASI-OUTDOORRENT-' + orderId + '-' + amount,
            width: 190,
            height: 190,
            correctLevel: QRCode.CorrectLevel.H
        });

    }

});
</script>

</body>
</html>