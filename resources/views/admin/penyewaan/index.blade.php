@extends('admin.layouts.app')

@section('title', 'Data Penyewaan')

@section('breadcrumb')
    Data Penyewaan
@endsection

@push('styles')
<style>
    .rental-page {
        --rental-primary: #012d1d;
        --rental-primary-light: #1b4332;
        --rental-green: #2c694e;
        --rental-background: #eef5ee;
        --rental-surface: #ffffff;
        --rental-text: #17251c;
        --rental-muted: #7b897f;
        --rental-border: #e5ece5;
        color: var(--rental-text);
        font-family: 'DM Sans', sans-serif;
    }

    .rental-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .rental-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .rental-page .page-header h1 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0 0 7px;
        color: var(--rental-text);
    }

    .rental-page .page-header p {
        margin: 0;
        color: var(--rental-muted);
        font-size: 12px;
    }

    .rental-page .header-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: #e4eee5;
        color: var(--rental-primary);
        font-size: 24px;
        flex-shrink: 0;
    }

    /* ALERT */

    .rental-page .alert {
        border: none;
        border-radius: 8px;
        font-size: 12px;
    }

    /* SUMMARY */

    .rental-page .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .rental-page .summary-card {
        position: relative;
        padding: 19px;
        background: white;
        border: 1px solid var(--rental-border);
        border-radius: 11px;
        overflow: hidden;
    }

    .rental-page .summary-card::after {
        content: '';
        position: absolute;
        width: 4px;
        height: 100%;
        top: 0;
        left: 0;
        background: var(--rental-green);
    }

    .rental-page .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .rental-page .summary-label {
        color: var(--rental-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .rental-page .summary-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #edf3ed;
        color: var(--rental-primary);
        font-size: 16px;
    }

    .rental-page .summary-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: var(--rental-text);
        line-height: 1.2;
    }

    .rental-page .summary-caption {
        margin-top: 6px;
        color: var(--rental-muted);
        font-size: 10px;
    }

    /* PANEL */

    .rental-page .transaction-panel {
        background: white;
        border: 1px solid var(--rental-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .rental-page .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 21px 23px;
        border-bottom: 1px solid var(--rental-border);
        gap: 12px;
    }

    .rental-page .panel-heading h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: var(--rental-text);
    }

    .rental-page .panel-heading p {
        margin: 5px 0 0;
        color: var(--rental-muted);
        font-size: 11px;
    }

    .rental-page .total-badge {
        padding: 7px 12px;
        border-radius: 20px;
        background: #edf3ed;
        color: var(--rental-primary);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FILTER */

    .rental-page .filter-area {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 23px;
        background: #fafcf9;
        border-bottom: 1px solid var(--rental-border);
    }

    .rental-page .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 360px;
    }

    .rental-page .search-wrapper i {
        position: absolute;
        left: 12px;
        top: 11px;
        color: var(--rental-muted);
        font-size: 14px;
    }

    .rental-page .search-input,
    .rental-page .status-filter {
        height: 38px;
        border: 1px solid var(--rental-border);
        border-radius: 7px;
        background: white;
        color: var(--rental-text);
        font-family: inherit;
        font-size: 11px;
        outline: none;
    }

    .rental-page .search-input {
        width: 100%;
        padding: 0 12px 0 35px;
    }

    .rental-page .status-filter {
        width: 190px;
        padding: 0 10px;
    }

    .rental-page .search-input:focus,
    .rental-page .status-filter:focus {
        border-color: #8eaf96;
        box-shadow: 0 0 0 3px rgba(44, 105, 78, .08);
    }

    /* TABLE */

    .rental-page .table-responsive {
        padding: 0 15px;
    }

    .rental-page .table {
        min-width: 1200px;
        margin: 0;
    }

    .rental-page .table thead th {
        padding: 16px 11px;
        border-bottom: 1px solid var(--rental-border);
        color: #879188;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rental-page .table tbody td {
        padding: 15px 11px;
        border-color: #edf1ed;
        color: #536057;
        font-size: 11px;
        vertical-align: middle;
    }

    .rental-page .table tbody tr:hover {
        background: #fafcf9;
    }

    .rental-page .number-cell {
        color: #a0aaa2 !important;
        text-align: center;
    }

    .rental-page .customer-name {
        display: block;
        color: var(--rental-text);
        font-size: 12px;
        font-weight: 700;
    }

    .rental-page .customer-phone {
        display: block;
        margin-top: 4px;
        color: var(--rental-muted);
        font-size: 10px;
    }

    .rental-page .product-name {
        color: var(--rental-text);
        font-weight: 700;
    }

    .rental-page .price {
        color: var(--rental-primary);
        font-weight: 800;
        white-space: nowrap;
    }

    .rental-page .quantity {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 5px;
        background: #edf3ed;
        color: #41634a;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* KTP */

    .rental-page .btn-ktp {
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

    .rental-page .btn-ktp:hover {
        background: #dceade;
        color: var(--rental-primary);
    }

    /* STATUS */

    .rental-page .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rental-page .status-menunggu {
        background: #fff2df;
        color: #a66a16;
    }

    .rental-page .status-disetujui {
        background: #e5f4e9;
        color: #276340;
    }

    .rental-page .status-ditolak {
        background: #fdebea;
        color: #bd4b43;
    }

    .rental-page .status-lain {
        background: #edf0f1;
        color: #647078;
    }

    /* ACTION */

    .rental-page .action-group {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .rental-page .btn-approve,
    .rental-page .btn-reject {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border: none;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .rental-page .btn-approve {
        background: #e5f4e9;
        color: #276340;
    }

    .rental-page .btn-approve:hover {
        background: #cce8d4;
    }

    .rental-page .btn-reject {
        background: #fff0ee;
        color: #bd4b43;
    }

    .rental-page .btn-reject:hover {
        background: #fbdedb;
    }

    .rental-page .processed {
        color: var(--rental-muted);
        font-size: 10px;
        white-space: nowrap;
    }

    /* EMPTY STATE */

    .rental-page .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .rental-page .empty-state i {
        display: block;
        margin-bottom: 12px;
        color: #a6b5a5;
        font-size: 36px;
    }

    .rental-page .empty-state h6 {
        color: var(--rental-text);
        font-size: 14px;
        font-weight: 800;
    }

    .rental-page .empty-state p {
        color: var(--rental-muted);
        font-size: 11px;
        margin-bottom: 0;
    }

    /* FOOTER */

    .rental-page .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 23px;
        background: #fafcf9;
        border-top: 1px solid var(--rental-border);
        color: var(--rental-muted);
        font-size: 10px;
    }

    .rental-page .page-footer {
        padding: 25px 0 5px;
        color: #9aa69c;
        text-align: center;
        font-size: 10px;
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .rental-page .page-header h1 {
            font-size: 23px;
        }
    }

    @media (max-width: 650px) {
        .rental-page .page-header {
            align-items: flex-start;
        }

        .rental-page .page-header h1 {
            font-size: 22px;
        }

        .rental-page .header-icon {
            width: 43px;
            height: 43px;
            font-size: 20px;
        }

        .rental-page .summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .rental-page .summary-card {
            padding: 14px;
        }

        .rental-page .summary-number {
            font-size: 23px;
        }

        .rental-page .filter-area {
            align-items: stretch;
            flex-direction: column;
            padding: 15px;
        }

        .rental-page .search-wrapper {
            max-width: none;
        }

        .rental-page .status-filter {
            width: 100%;
        }

        .rental-page .panel-heading {
            padding: 17px;
        }

        .rental-page .table-footer {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px 17px;
        }

        .rental-page .action-group {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush

@section('content')

<div class="rental-page">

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
            <h1>Data Penyewaan</h1>
            <p>Kelola dan pantau pemesanan alat outdoor pelanggan.</p>
        </div>

        <div class="header-icon">
            <i class="bi bi-clipboard-check"></i>
        </div>
    </div>

    {{-- STATISTICS --}}
    @php
        $totalPenyewaan = $penyewaans->count();

        $menungguPersetujuan = $penyewaans->where('status', 'menunggu')->count();

        $totalDisetujui = $penyewaans->where('status', 'disetujui')->count();
    @endphp

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Total Pesanan</span>
                <div class="summary-icon">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>

            <div class="summary-number">{{ $totalPenyewaan }}</div>

            <div class="summary-caption">
                Seluruh data penyewaan
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Menunggu Persetujuan</span>
                <div class="summary-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="summary-number">{{ $menungguPersetujuan }}</div>

            <div class="summary-caption">
                Pesanan yang perlu diperiksa
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Pesanan Disetujui</span>
                <div class="summary-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <div class="summary-number">{{ $totalDisetujui }}</div>

            <div class="summary-caption">
                Pesanan berhasil disetujui
            </div>
        </div>

    </div>

    {{-- TRANSACTION PANEL --}}
    <section class="transaction-panel">

        <div class="panel-heading">
            <div>
                <h5>Daftar Penyewaan</h5>
                <p>Informasi pesanan dan status penyewaan pelanggan.</p>
            </div>

            <div class="total-badge">
                <i class="bi bi-clipboard-check me-1"></i>
                {{ $totalPenyewaan }} Pesanan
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
                <option value="menunggu">Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table" id="penyewaanTable">

                <thead>
                    <tr>
                        <th class="text-center">No.</th>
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

                        @php
                            $namaPenyewa = $penyewaan->nama_penyewa ?? '-';
                            $namaAlat = $penyewaan->alat->nama_alat ?? 'Alat tidak ditemukan';
                            $status = $penyewaan->status;

                            $namaStatus = match ($status) {
                                'menunggu' => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                default => ucfirst($status ?? 'Tidak diketahui'),
                            };

                            $kelasStatus = match ($status) {
                                'menunggu' => 'status-menunggu',
                                'disetujui' => 'status-disetujui',
                                'ditolak' => 'status-ditolak',
                                default => 'status-lain',
                            };
                        @endphp

                        <tr
                            class="rental-row"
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
                            </td>

                            <td>
                                <span class="customer-phone">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $penyewaan->no_hp ?? '-' }}
                                </span>
                            </td>

                            {{-- FOTO KTP --}}
                            <td>
                                @if ($penyewaan->foto_ktp)
                                    <a
                                        href="{{ route('admin.penyewaan.foto-ktp', $penyewaan->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-ktp"
                                    >
                                        <i class="bi bi-image"></i>
                                        Lihat KTP
                                    </a>
                                @else
                                    <span class="status-badge status-ditolak">
                                        Belum tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="product-name">
                                    {{ $namaAlat }}
                                </span>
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

                            {{-- STATUS --}}
                            <td>
                                <span class="status-badge {{ $kelasStatus }}">
                                    {{ $namaStatus }}
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                @if ($penyewaan->status === 'menunggu')

                                    <div class="action-group">

                                        {{-- SETUJUI --}}
                                        <form
                                            action="{{ route('admin.penyewaan.setujui', $penyewaan->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Setujui pesanan ini? Stok alat akan dikurangi sesuai jumlah pesanan.')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-approve">
                                                <i class="bi bi-check-circle"></i>
                                                Setujui
                                            </button>
                                        </form>

                                        {{-- TOLAK --}}
                                        <form
                                            action="{{ route('admin.penyewaan.tolak', $penyewaan->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak pesanan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-reject">
                                                <i class="bi bi-x-circle"></i>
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
                                <p>Pesanan pelanggan akan muncul di halaman ini.</p>
                            </td>
                        </tr>

                    @endforelse

                    {{-- SEARCH EMPTY STATE --}}
                    <tr id="noSearchResult" style="display:none">
                        <td colspan="11" class="empty-state">
                            <i class="bi bi-search"></i>
                            <h6>Data Tidak Ditemukan</h6>
                            <p>Coba gunakan kata kunci atau status yang berbeda.</p>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        {{-- TABLE FOOTER --}}
        <div class="table-footer">
            <span id="resultCount">
                Menampilkan {{ $totalPenyewaan }} dari {{ $totalPenyewaan }} pesanan
            </span>

            <span>
                <i class="bi bi-shield-check me-1"></i>
                Data penyewaan OutdoorRent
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
    const rows = document.querySelectorAll('.rental-row');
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

        noResult.style.display =
            visibleCount === 0 && rows.length > 0 ? '' : 'none';

        resultCount.textContent =
            'Menampilkan ' + visibleCount +
            ' dari ' + rows.length + ' pesanan';

    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);

});
</script>
@endpush