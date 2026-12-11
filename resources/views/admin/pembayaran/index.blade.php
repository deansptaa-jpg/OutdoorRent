@extends('admin.layouts.app')

@section('title', 'Data Pembayaran | OutdoorRent')
@section('breadcrumb', 'Data Pembayaran')

@push('styles')
<style>
    :root {
        --primary: #012d1d;
        --primary-light: #1b4332;
        --secondary: #2c694e;
        --green: #2c694e;
        --primary-dark: #012d1d;
        --background: #eef5ee;
        --surface: #ffffff;
        --surface-soft: #f5f9f5;
        --text: #17251c;
        --muted: #7b897f;
        --border: #e5ece5;
    }

    .payment-page {
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .payment-page * {
        box-sizing: border-box;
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
        color: var(--primary-light);
        font-size: 24px;
        flex-shrink: 0;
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
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(25, 55, 35, .025);
    }

    .summary-card::after {
        content: '';
        position: absolute;
        width: 4px;
        height: 100%;
        top: 0;
        left: 0;
        background: var(--secondary);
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
        background: #eaf2eb;
        color: var(--secondary);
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
    .payment-page .alert {
        border: none;
        border-radius: 9px;
        font-size: 12px;
    }

    /* TRANSACTION PANEL */
    .transaction-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(25, 55, 35, .025);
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
        background: #eaf2eb;
        color: var(--primary-light);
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
        background: #fcfdfc;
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
        border-radius: 8px;
        background: #f5f8f5;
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
        background: white;
        box-shadow: 0 0 0 3px rgba(44, 105, 78, .08);
    }

    /* TABLE */
    .payment-page .table-responsive {
        padding: 0 15px;
    }

    .payment-page .table {
        min-width: 1100px;
        margin: 0;
    }

    .payment-page .table thead th {
        padding: 16px 11px;
        border-bottom: 1px solid var(--border);
        color: #89958b;
        background: white;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .payment-page .table tbody td {
        padding: 15px 11px;
        border-color: #edf1ed;
        color: #536057;
        font-size: 11px;
        vertical-align: middle;
    }

    .payment-page .table tbody tr:hover {
        background: #f9fcf9;
    }

    .number-cell {
        color: #9ba69d !important;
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
        color: var(--primary-light);
        font-weight: 800;
        white-space: nowrap;
    }

    .method-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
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
        border-radius: 7px;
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
        border-radius: 7px;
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
        border-radius: 7px;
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
        margin-bottom: 0;
    }

    /* FOOTER */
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

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 650px) {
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
    }

    @media (max-width: 380px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


@section('content')
<div class="payment-page">

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Manajemen Transaksi
            </div>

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

            <div class="summary-number">{{ $totalPembayaran }}</div>
            <div class="summary-caption">Seluruh data pembayaran</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Menunggu Verifikasi</span>
                <div class="summary-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="summary-number">{{ $menungguVerifikasi }}</div>
            <div class="summary-caption">Perlu diperiksa oleh admin</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Pembayaran Lunas</span>
                <div class="summary-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <div class="summary-number">{{ $totalLunas }}</div>
            <div class="summary-caption">Berhasil diverifikasi</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Pembayaran Ditolak</span>
                <div class="summary-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>

            <div class="summary-number">{{ $totalDitolak }}</div>
            <div class="summary-caption">Transaksi yang ditolak</div>
        </div>

    </div>

    {{-- TRANSACTION PANEL --}}
    <section class="transaction-panel">

        <div class="panel-heading">
            <div>
                <h5>Riwayat Transaksi</h5>
                <p>Informasi pembayaran dari seluruh pesanan pelanggan.</p>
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

                <input
                    type="text"
                    id="searchInput"
                    class="search-input"
                    placeholder="Cari nama penyewa atau alat..."
                >
            </div>

            <select class="status-filter" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="belum_dibayar">Belum Dibayar</option>
                <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                <option value="lunas">Lunas</option>
                <option value="ditolak">Ditolak</option>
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

                        <tr
                            class="payment-row"
                            data-name="{{ strtolower($namaPenyewa . ' ' . $namaAlat) }}"
                            data-status="{{ $status }}"
                        >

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
                                    <a
                                        href="{{ route('admin.pembayaran.bukti', $pembayaran->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-proof"
                                    >
                                        <i class="bi bi-image"></i>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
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
                                            onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                                        >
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
                                            onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <textarea
                                                name="catatan_admin"
                                                class="reject-note mb-1"
                                                placeholder="Alasan penolakan..."
                                                required
                                            ></textarea>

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

</div>
@endsection


@push('scripts')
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
@endpush