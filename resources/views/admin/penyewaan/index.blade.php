
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Penyewaan - OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #234b35;
            --background: #f5f7f4;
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
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--primary);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 48px;
            color: white;
            text-decoration: none;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand i {
            font-size: 27px;
        }

        .brand span {
            color: #b9d0b7;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 13px;
            color: rgba(255,255,255,.45);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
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
            color: rgba(255,255,255,.72);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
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
            border-top: 1px solid rgba(255,255,255,.14);
            padding-top: 20px;
        }

        .sidebar-bottom form {
            width: 100%;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            border: none;
            background: transparent;
            color: rgba(255,255,255,.75);
            padding: 11px 14px;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            border-radius: 8px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.12);
            color: white;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin: 0 0 5px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e4ede3;
            color: var(--primary);
            font-size: 18px;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-info span {
            color: var(--muted);
            font-size: 11px;
        }

        /* SUMMARY */

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 24px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .summary-number {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary);
            margin-top: 5px;
        }

        .summary-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #edf3ec;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* TABLE CARD */

        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 24px;
            border-bottom: 1px solid var(--border);
            gap: 10px;
        }

        .table-header h5 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .table-header p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .data-count {
            background: #edf3ec;
            color: var(--primary);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-responsive {
            padding: 0 24px 15px;
        }

        .table {
            margin: 0;
            white-space: nowrap;
        }

        .table thead th {
            background: white;
            color: #879188;
            border-bottom: 1px solid var(--border);
            border-top: none;
            padding: 17px 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .table tbody td {
            padding: 17px 12px;
            border-color: #f0f2ef;
            font-size: 12px;
            color: #536057;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fafcf9;
        }

        .number-cell {
            color: #a0aaa2 !important;
        }

        .customer-name {
            color: #26352b;
            font-weight: 700;
        }

        .phone {
            color: #536057;
        }

        .price {
            color: #26352b;
            font-weight: 700;
        }

        .quantity {
            background: #f1f4f0;
            color: #536057;
            padding: 6px 9px;
            border-radius: 5px;
            font-weight: 700;
        }

        /* KTP BUTTON */

        .btn-ktp {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 6px;
            background: #edf3ec;
            border: 1px solid #e0e9de;
            color: #315b3b;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-ktp:hover {
            background: #dce9da;
            color: var(--primary);
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-menunggu {
            background: #fff4dc;
            color: #a87919;
        }

        .status-disetujui {
            background: #e5f3e7;
            color: #327044;
        }

        .status-ditolak {
            background: #fce9e7;
            color: #bd5147;
        }

        .status-lain {
            background: #f0f1f0;
            color: #66716a;
        }

        /* ACTION BUTTONS */

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-approve,
        .btn-reject {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-approve {
            background: #edf3ec;
            color: #315b3b;
            border: 1px solid #e0e9de;
        }

        .btn-approve:hover {
            background: #dce9da;
            color: var(--primary);
        }

        .btn-reject {
            background: #fff1ef;
            color: #c25a4d;
            border: 1px solid #f5e1de;
        }

        .btn-reject:hover {
            background: #fbe1dd;
            color: #a83e33;
        }

        .processed {
            color: var(--muted);
            font-size: 11px;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
        }

        .empty-state i {
            font-size: 35px;
            color: #a6b5a5;
            display: block;
            margin-bottom: 12px;
        }

        .empty-state h6 {
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 0;
        }

        /* ALERT */

        .alert {
            border-radius: 8px;
            font-size: 12px;
        }

        /* FOOTER */

        .page-footer {
            margin-top: 28px;
            text-align: center;
            color: #a0aaa2;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand div,
            .menu-label,
            .sidebar-menu a span,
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

            .main-content {
                margin-left: 75px;
                padding: 30px 25px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .admin-profile {
                display: none;
            }

            .table-header {
                padding: 18px;
            }

            .table-responsive {
                padding: 0 15px 12px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="brand">
            <i class="bi bi-mountains"></i>
            <div>OutdoorRent<span>.</span></div>
        </a>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.alat.index') }}">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Alat</span>
            </a>

            <a href="{{ route('admin.penyewaan.index') }}" class="active">
                <i class="bi bi-clipboard-check"></i>
                <span>Data Penyewaan</span>
            </a>

            <a href="{{ route('alat.index') }}">
                <i class="bi bi-shop"></i>
                <span>Lihat Katalog</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="logout-btn"
                        onclick="return confirm('Yakin ingin keluar dari akun admin?')">

                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>

                </button>
            </form>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="page-heading">
                <h1>Daftar Penyewaan</h1>
                <p>Kelola dan pantau pemesanan alat outdoor.</p>
            </div>

            <div class="admin-profile">

                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="profile-info">
                    <strong>Administrator</strong>
                    <span>Admin</span>
                </div>

            </div>

        </header>


        <!-- ALERT SUCCESS -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        <!-- ALERT ERROR -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        <!-- VALIDATION ERROR -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- SUMMARY -->
        <div class="row">

            <div class="col-md-6 col-lg-4">

                <div class="summary-card d-flex justify-content-between align-items-center">

                    <div>
                        <div class="summary-label">Total Pesanan</div>

                        <div class="summary-number">
                            {{ $penyewaans->count() }}
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>

                </div>

            </div>

            <div class="col-md-6 col-lg-4">

                <div class="summary-card d-flex justify-content-between align-items-center">

                    <div>
                        <div class="summary-label">Menunggu Persetujuan</div>

                        <div class="summary-number">
                            {{ $penyewaans->where('status', 'menunggu')->count() }}
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                </div>

            </div>

            <div class="col-md-6 col-lg-4">

                <div class="summary-card d-flex justify-content-between align-items-center">

                    <div>
                        <div class="summary-label">Pesanan Disetujui</div>

                        <div class="summary-number">
                            {{ $penyewaans->where('status', 'disetujui')->count() }}
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- TABLE -->
        <section class="table-card">

            <div class="table-header">

                <div>
                    <h5>Data Penyewaan</h5>
                    <p>Informasi pesanan dan status penyewaan pelanggan.</p>
                </div>

                <div class="data-count">
                    {{ $penyewaans->count() }} Pesanan
                </div>

            </div>


            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Penyewa</th>
                            <th>Nomor HP</th>
                            <th>Foto KTP</th>
                            <th>Nama Alat</th>
                            <th>Tanggal Sewa</th>
                            <th>Tanggal Kembali</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($penyewaans as $penyewaan)

                            <tr>

                                <td class="number-cell">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $penyewaan->nama_penyewa }}
                                    </span>
                                </td>

                                <td class="phone">
                                    {{ $penyewaan->no_hp }}
                                </td>

                                <!-- FOTO KTP -->
                                <td>

                                    @if ($penyewaan->foto_ktp)

                                        <a href="{{ route('admin.penyewaan.foto-ktp', $penyewaan->id) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn-ktp">

                                            <i class="bi bi-image"></i>
                                            Lihat KTP

                                        </a>

                                    @else

                                        <span class="status status-ditolak">
                                            Belum tersedia
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $penyewaan->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="quantity">
                                        {{ $penyewaan->jumlah }} unit
                                    </span>
                                </td>

                                <td>
                                    <span class="price">
                                        Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                                    </span>
                                </td>


                                <!-- STATUS -->
                                <td>

                                    @if ($penyewaan->status === 'menunggu')

                                        <span class="status status-menunggu">
                                            Menunggu
                                        </span>

                                    @elseif ($penyewaan->status === 'disetujui')

                                        <span class="status status-disetujui">
                                            Disetujui
                                        </span>

                                    @elseif ($penyewaan->status === 'ditolak')

                                        <span class="status status-ditolak">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="status status-lain">
                                            {{ ucfirst($penyewaan->status ?? 'Tidak diketahui') }}
                                        </span>

                                    @endif

                                </td>


                                <!-- ACTION -->
                                <td>

                                    @if ($penyewaan->status === 'menunggu')

                                        <div class="action-group">

                                            <form action="{{ route('admin.penyewaan.setujui', $penyewaan->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Setujui pesanan ini? Stok alat akan dikurangi sesuai jumlah pesanan.')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-approve">
                                                    <i class="bi bi-check-lg"></i>
                                                    Setujui
                                                </button>

                                            </form>


                                            <form action="{{ route('admin.penyewaan.tolak', $penyewaan->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menolak pesanan ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-reject">
                                                    <i class="bi bi-x-lg"></i>
                                                    Tolak
                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        <span class="processed">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah diproses
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="11" class="empty-state">

                                    <i class="bi bi-inbox"></i>

                                    <h6>Belum Ada Data Penyewaan</h6>

                                    <p>
                                        Pesanan pelanggan akan muncul di halaman ini.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


        <!-- BACK BUTTON -->
        <div class="mt-3">

            <a href="{{ route('admin.alat.index') }}"
               class="btn btn-outline-secondary btn-sm">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Kelola Alat

            </a>

        </div>


        <!-- FOOTER -->
        <footer class="page-footer">
            © {{ date('Y') }} OutdoorRent
            <br>
            Sistem Informasi Penyewaan Alat Outdoor.
        </footer>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
