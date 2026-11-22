
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemesanan Alat | OutdoorRent</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #234b35;
            --green-dark: #193b29;
            --green-soft: #edf3ee;
            --text: #26352b;
            --muted: #7b877e;
            --border: #e5eae5;
            --background: #f7f9f6;
        }

        * {
            box-sizing: border-box;
            font-family: 'DM Sans', sans-serif;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        /* =========================
           MAIN CONTAINER
        ========================= */

        .booking-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 45px 35px;
        }

        .booking-card {
            width: 100%;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 45px rgba(28, 54, 36, .06);
        }

        /* =========================
           PRODUCT PANEL
        ========================= */

        .product-panel {
            height: 100%;
            min-height: 100%;
            padding: 48px 40px;
            background: #f0f4ef;
        }

        .product-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .product-label i {
            font-size: 16px;
        }

        .product-name {
            font-size: 30px;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -.8px;
            color: var(--text);
            margin-top: 18px;
            margin-bottom: 0;
        }

        .product-image-wrapper {
            width: 100%;
            margin: 30px 0;
        }

        .product-image {
            width: 100%;
            height: 340px;
            object-fit: contain;
            object-position: center;
            display: block;
            border-radius: 15px;
            background: #fff;
            padding: 12px;
        }

        .product-image-placeholder {
            width: 100%;
            height: 340px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-radius: 15px;
            background: #e5ebe4;
            color: #879187;
            font-size: 13px;
        }

        .product-image-placeholder i {
            font-size: 48px;
        }

        .price-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .price {
            margin-top: 5px;
            color: var(--green);
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .price-period {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .stock-info {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 12px 17px;
            background: #fff;
            border: 1px solid #e7ece6;
            border-radius: 9px;
            color: #425449;
            font-size: 13px;
            font-weight: 700;
        }

        .stock-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #39a66a;
        }

        .product-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #dce5dc;
            color: #66736a;
            font-size: 13px;
            line-height: 1.8;
        }

        .product-note i {
            margin-top: 2px;
            color: var(--green);
            font-size: 18px;
        }

        .back-catalog {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 35px;
            color: var(--green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .back-catalog:hover {
            color: var(--green-dark);
            gap: 13px;
        }

        /* =========================
           FORM PANEL
        ========================= */

        .form-panel {
            padding: 50px 60px;
        }

        .form-title {
            margin: 0 0 8px;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: var(--text);
        }

        .form-description {
            margin-bottom: 30px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        /* SECTION HEADING */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 32px 0 20px;
        }

        .section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            background: var(--green-soft);
            border-radius: 12px;
            color: var(--green);
            font-size: 20px;
        }

        .section-heading h6 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: var(--text);
        }

        .section-heading small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        /* FORM INPUT */

        .form-label {
            margin-bottom: 9px;
            color: #34443a;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            min-height: 51px;
            padding: 13px 16px;
            border: 1px solid #e1e8e1;
            border-radius: 9px;
            background: #fff;
            color: var(--text);
            font-size: 14px;
            box-shadow: none !important;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--green);
            background: #fff;
        }

        .form-control::placeholder {
            color: #aab3ab;
        }

        input[type="file"].form-control {
            padding: 11px 13px;
        }

        .form-text {
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .mb-3 {
            margin-bottom: 22px !important;
        }

        .invalid-feedback {
            font-size: 12px;
        }

        /* =========================
           PRIVACY INFORMATION
        ========================= */

        .privacy-note {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 30px;
            padding: 18px 20px;
            border: 1px solid #e4ebe2;
            border-radius: 10px;
            background: #f5f8f4;
            color: #66736a;
            font-size: 12px;
            line-height: 1.8;
        }

        .privacy-note i {
            flex-shrink: 0;
            color: var(--green);
            font-size: 21px;
        }

        .privacy-note strong {
            display: block;
            margin-bottom: 3px;
            color: var(--green);
            font-size: 13px;
        }

        /* =========================
           SUBMIT BUTTON
        ========================= */

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 55px;
            margin-top: 24px;
            padding: 14px 20px;
            border: none;
            border-radius: 9px;
            background: var(--green);
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            transition: .25s;
        }

        .btn-submit:hover {
            background: var(--green-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(35, 75, 53, .15);
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            width: 100%;
            padding: 25px 35px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
        }

        .footer-inner {
            max-width: 1430px;
            margin: 0 auto;
        }

        /* =========================
           TABLET
        ========================= */

        @media (max-width: 1100px) {
            .booking-container {
                padding: 30px 22px;
            }

            .product-panel {
                padding: 35px 28px;
            }

            .form-panel {
                padding: 40px 35px;
            }

            .product-image,
            .product-image-placeholder {
                height: 280px;
            }

            .product-name {
                font-size: 26px;
            }
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 767px) {
            .booking-container {
                padding: 16px 12px;
            }

            .booking-card {
                border-radius: 14px;
            }

            .product-panel {
                padding: 28px 22px;
            }

            .product-name {
                font-size: 24px;
            }

            .product-image,
            .product-image-placeholder {
                height: 240px;
            }

            .price {
                font-size: 27px;
            }

            .form-panel {
                padding: 30px 22px;
            }

            .form-title {
                font-size: 23px;
            }

            .form-description {
                font-size: 13px;
            }

            .section-heading {
                margin-top: 27px;
            }

            .footer {
                padding: 20px 15px;
                text-align: center;
            }
        }

        @media (max-width: 400px) {
            .product-image,
            .product-image-placeholder {
                height: 200px;
            }

            .form-panel {
                padding: 25px 17px;
            }

            .product-panel {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>

    <main class="booking-container">

        <div class="booking-card">

            <div class="row g-0">

                <!-- ==================================
                     PANEL INFORMASI ALAT
                =================================== -->

                <div class="col-lg-4">

                    <div class="product-panel">

                        <div class="product-label">
                            <i class="bi bi-check-circle-fill"></i>
                            Produk yang dipilih
                        </div>

                        <h2 class="product-name">
                            {{ $alat->nama_alat }}
                        </h2>

                        <!-- GAMBAR ALAT -->

                        <div class="product-image-wrapper">

                            @if ($alat->gambar)

                                <img
                                    src="{{ asset('gambar_alat/' . $alat->gambar) }}"
                                    alt="{{ $alat->nama_alat }}"
                                    class="product-image"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="product-image-placeholder" style="display:none;">
                                    <i class="bi bi-image"></i>
                                    <span>Foto alat tidak ditemukan</span>
                                </div>

                            @else

                                <div class="product-image-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span>Foto alat belum tersedia</span>
                                </div>

                            @endif

                        </div>

                        <!-- HARGA -->

                        <div class="price-label">
                            Harga sewa
                        </div>

                        <div class="price">
                            Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                        </div>

                        <div class="price-period">
                            per hari / unit
                        </div>

                        <!-- STOK -->

                        <div class="stock-info">
                            <span class="stock-dot"></span>
                            Stok tersedia: {{ $alat->stok }} unit
                        </div>

                        <!-- INFORMASI -->

                        <div class="product-note">
                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                Pastikan Anda telah memilih alat yang sesuai dengan kebutuhan. Periksa kembali tanggal penyewaan dan jumlah alat sebelum mengajukan pemesanan.
                            </div>
                        </div>

                        <!-- KEMBALI KE KATALOG -->

                        <a href="{{ route('alat.index') }}" class="back-catalog">
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke katalog alat
                        </a>

                    </div>

                </div>

                <!-- ==================================
                     PANEL FORM PEMESANAN
                =================================== -->

                <div class="col-lg-8">

                    <div class="form-panel">

                        <h1 class="form-title">
                            Informasi Penyewaan
                        </h1>

                        <p class="form-description">
                            Lengkapi informasi di bawah ini untuk mengajukan pemesanan alat melalui OutdoorRent.
                        </p>

                        <!-- PESAN ERROR -->

                        @if ($errors->any())

                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan!</strong>

                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>

                        @endif

                        <form
                            action="{{ route('penyewaan.store') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="alat_id"
                                value="{{ $alat->id }}"
                            >

                            <!-- DATA PENYEWA -->

                            <div class="section-heading">

                                <div class="section-icon">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <h6>Data Penyewa</h6>
                                    <small>Masukkan informasi diri dan kontak Anda</small>
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="nama_penyewa"
                                    class="form-control @error('nama_penyewa') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap Anda"
                                    value="{{ old('nama_penyewa') }}"
                                    required
                                >

                                @error('nama_penyewa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Nomor Handphone
                                </label>

                                <input
                                    type="tel"
                                    name="no_hp"
                                    class="form-control @error('no_hp') is-invalid @enderror"
                                    placeholder="Contoh: 081234567890"
                                    value="{{ old('no_hp') }}"
                                    required
                                >

                                @error('no_hp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- IDENTITAS -->

                            <div class="section-heading">

                                <div class="section-icon">
                                    <i class="bi bi-card-image"></i>
                                </div>

                                <div>
                                    <h6>Dokumen Identitas</h6>
                                    <small>Unggah dokumen untuk proses verifikasi</small>
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Foto KTP
                                </label>

                                <input
                                    type="file"
                                    name="foto_ktp"
                                    class="form-control @error('foto_ktp') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png"
                                    required
                                >

                                <div class="form-text">
                                    Format yang diperbolehkan: JPG, JPEG, dan PNG.
                                </div>

                                @error('foto_ktp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- DETAIL PENYEWAAN -->

                            <div class="section-heading">

                                <div class="section-icon">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </div>

                                <div>
                                    <h6>Detail Penyewaan</h6>
                                    <small>Tentukan periode dan jumlah alat yang ingin disewa</small>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Tanggal Mulai Sewa
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_sewa"
                                        id="tanggal_sewa"
                                        class="form-control @error('tanggal_sewa') is-invalid @enderror"
                                        min="{{ date('Y-m-d') }}"
                                        value="{{ old('tanggal_sewa') }}"
                                        required
                                    >

                                    @error('tanggal_sewa')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Tanggal Kembali
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_kembali"
                                        id="tanggal_kembali"
                                        class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                        value="{{ old('tanggal_kembali') }}"
                                        required
                                    >

                                    @error('tanggal_kembali')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Jumlah Alat
                                </label>

                                <input
                                    type="number"
                                    name="jumlah"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    min="1"
                                    max="{{ $alat->stok }}"
                                    value="{{ old('jumlah', 1) }}"
                                    placeholder="Masukkan jumlah alat"
                                    required
                                >

                                <div class="form-text">
                                    Maksimal jumlah pemesanan adalah {{ $alat->stok }} unit.
                                </div>

                                @error('jumlah')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- KEAMANAN DATA -->

                            <div class="privacy-note">

                                <i class="bi bi-shield-lock-fill"></i>

                                <div>
                                    <strong>Privasi dan Keamanan Data</strong>

                                    Data pribadi serta dokumen identitas Anda digunakan untuk keperluan administrasi dan verifikasi penyewaan.
                                </div>

                            </div>

                            <!-- SUBMIT -->

                            <button type="submit" class="btn btn-submit">

                                Ajukan Pemesanan

                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-inner d-flex flex-column flex-md-row justify-content-between gap-2">

            <span>
                © {{ date('Y') }} OutdoorRent. All rights reserved.
            </span>

            <span>
                Temani petualanganmu bersama OutdoorRent.
            </span>

        </div>

    </footer>

    <!-- JAVASCRIPT TANGGAL -->

    <script>
        const tanggalSewa = document.getElementById('tanggal_sewa');
        const tanggalKembali = document.getElementById('tanggal_kembali');

        function updateTanggalKembali() {

            if (!tanggalSewa.value) {
                return;
            }

            const tanggal = new Date(tanggalSewa.value + 'T00:00:00');

            tanggal.setDate(tanggal.getDate() + 1);

            const tahun = tanggal.getFullYear();
            const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
            const hari = String(tanggal.getDate()).padStart(2, '0');

            const tanggalMinimum = `${tahun}-${bulan}-${hari}`;

            tanggalKembali.min = tanggalMinimum;

            if (
                tanggalKembali.value &&
                tanggalKembali.value < tanggalMinimum
            ) {
                tanggalKembali.value = '';
            }
        }

        tanggalSewa.addEventListener('change', updateTanggalKembali);

        updateTanggalKembali();
    </script>

</body>
</html>
