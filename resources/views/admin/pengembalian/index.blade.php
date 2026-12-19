@extends('admin.layouts.app')

@section('title', 'Pengembalian Alat')

@section('breadcrumb')
    Pengembalian Alat
@endsection

@push('styles')
<style>
    .return-page {
        --primary: #012d1d;
        --green: #2c694e;
        --background: #eef5ee;
        --text: #17251c;
        --muted: #7b897f;
        --border: #e5ece5;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .return-page * {
        box-sizing: border-box;
    }

    .return-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .return-page .page-header h1 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0 0 7px;
    }

    .return-page .page-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }

    .return-page .header-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: #e4eee5;
        color: var(--primary);
        font-size: 24px;
    }

    .return-page .alert {
        border: none;
        border-radius: 8px;
        font-size: 12px;
    }

    .return-page .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .return-page .summary-card {
        position: relative;
        padding: 19px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 11px;
        overflow: hidden;
    }

    .return-page .summary-card::after {
        content: '';
        position: absolute;
        width: 4px;
        height: 100%;
        top: 0;
        left: 0;
        background: var(--green);
    }

    .return-page .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .return-page .summary-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .return-page .summary-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #edf3ed;
        color: var(--primary);
        font-size: 16px;
    }

    .return-page .summary-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 27px;
        font-weight: 800;
    }

    .return-page .summary-caption {
        margin-top: 6px;
        color: var(--muted);
        font-size: 10px;
    }

    .return-page .transaction-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }

    .return-page .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 21px 23px;
        border-bottom: 1px solid var(--border);
        gap: 12px;
    }

    .return-page .panel-heading h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
    }

    .return-page .panel-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .return-page .total-badge {
        padding: 7px 12px;
        border-radius: 20px;
        background: #edf3ed;
        color: var(--primary);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .return-page .filter-area {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 23px;
        background: #fafcf9;
        border-bottom: 1px solid var(--border);
    }

    .return-page .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 360px;
    }

    .return-page .search-wrapper i {
        position: absolute;
        left: 12px;
        top: 11px;
        color: var(--muted);
        font-size: 14px;
    }

    .return-page .search-input,
    .return-page .status-filter {
        height: 38px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: white;
        color: var(--text);
        font-family: inherit;
        font-size: 11px;
        outline: none;
    }

    .return-page .search-input {
        width: 100%;
        padding: 0 12px 0 35px;
    }

    .return-page .status-filter {
        width: 190px;
        padding: 0 10px;
    }

    .return-page .table-responsive {
        padding: 0 15px;
    }

    .return-page .table {
        min-width: 1050px;
        margin: 0;
    }

    .return-page .table thead th {
        padding: 16px 11px;
        border-bottom: 1px solid var(--border);
        color: #879188;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .return-page .table tbody td {
        padding: 15px 11px;
        border-color: #edf1ed;
        color: #536057;
        font-size: 11px;
        vertical-align: middle;
    }

    .return-page .table tbody tr:hover {
        background: #fafcf9;
    }

    .return-page .number-cell {
        color: #a0aaa2 !important;
        text-align: center;
    }

    .return-page .customer-name,
    .return-page .product-name {
        display: block;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
    }

    .return-page .customer-phone {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    .return-page .quantity {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 5px;
        background: #edf3ed;
        color: #41634a;
        font-size: 10px;
        font-weight: 700;
    }

    .return-page .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .return-page .status-belum {
        background: #fff2df;
        color: #a66a16;
    }

    .return-page .status-terlambat {
        background: #fdebea;
        color: #bd4b43;
    }

    .return-page .status-sudah {
        background: #e5f4e9;
        color: #276340;
    }

    .return-page .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 11px;
        border: none;
        border-radius: 6px;
        background: #e5f4e9;
        color: #276340;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .return-page .btn-detail:hover {
        background: #cce8d4;
        color: var(--primary);
    }

    .return-page .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .return-page .empty-state i {
        display: block;
        margin-bottom: 12px;
        color: #a6b5a5;
        font-size: 36px;
    }

    .return-page .empty-state h6 {
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
    }

    .return-page .empty-state p {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 0;
    }

    .return-page .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 23px;
        background: #fafcf9;
        border-top: 1px solid var(--border);
        color: var(--muted);
        font-size: 10px;
    }

    .return-page .page-footer {
        padding: 25px 0 5px;
        color: #9aa69c;
        text-align: center;
        font-size: 10px;
    }

    @media (max-width: 650px) {
        .return-page .summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .return-page .filter-area {
            align-items: stretch;
            flex-direction: column;
            padding: 15px;
        }

        .return-page .search-wrapper {
            max-width: none;
        }

        .return-page .status-filter {
            width: 100%;
        }

        .return-page .table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="return-page">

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

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <h1>Pengembalian Alat</h1>
            <p>Kelola dan pantau pengembalian peralatan outdoor pelanggan.</p>
        </div>

        <div class="header-icon">
            <i class="bi bi-box-arrow-in-left"></i>
        </div>
    </div>

    @php
        $totalPengembalian = $penyewaans->count();

        $belumDikembalikan = $penyewaans
            ->where('status_pengembalian', 'belum_dikembalikan')
            ->count();

        $sudahDikembalikan = $penyewaans
            ->where('status_pengembalian', 'sudah_dikembalikan')
            ->count();

        $terlambat = $penyewaans->filter(function ($item) {
            return $item->status_pengembalian === 'belum_dikembalikan'
                && $item->tanggal_kembali->format('Y-m-d') < now()->toDateString();
        })->count();
    @endphp

    {{-- SUMMARY --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Total Penyewaan Aktif</span>
                <div class="summary-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>

            <div class="summary-number">{{ $totalPengembalian }}</div>

            <div class="summary-caption">
                Pesanan yang sudah disetujui
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Belum Dikembalikan</span>
                <div class="summary-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="summary-number">{{ $belumDikembalikan }}</div>

            <div class="summary-caption">
                Termasuk {{ $terlambat }} penyewaan terlambat
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Sudah Dikembalikan</span>
                <div class="summary-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <div class="summary-number">{{ $sudahDikembalikan }}</div>

            <div class="summary-caption">
                Alat sudah diterima admin
            </div>
        </div>

    </div>

    {{-- TABLE PANEL --}}
    <section class="transaction-panel">

        <div class="panel-heading">
            <div>
                <h5>Daftar Pengembalian</h5>
                <p>Informasi penyewaan dan status pengembalian alat.</p>
            </div>

            <div class="total-badge">
                <i class="bi bi-box-seam me-1"></i>
                {{ $totalPengembalian }} Data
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
                <option value="belum">Belum Dikembalikan</option>
                <option value="terlambat">Terlambat</option>
                <option value="sudah">Sudah Dikembalikan</option>
            </select>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th class="text-center">No.</th>
                        <th>Nama Penyewa</th>
                        <th>Nomor HP</th>
                        <th>Nama Alat</th>
                        <th>Tanggal Sewa</th>
                        <th>Tanggal Kembali</th>
                        <th>Jumlah</th>
                        <th>Status Pengembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($penyewaans as $penyewaan)

                        @php
                            $namaAlat = $penyewaan->alat->nama_alat ?? 'Alat tidak ditemukan';

                            $tanggalKembali = $penyewaan->tanggal_kembali->format('Y-m-d');

                            if ($penyewaan->status_pengembalian === 'sudah_dikembalikan') {
                                $statusLabel = 'Sudah Dikembalikan';
                                $statusClass = 'status-sudah';
                                $statusFilter = 'sudah';
                            } elseif ($tanggalKembali < now()->toDateString()) {
                                $statusLabel = 'Terlambat';
                                $statusClass = 'status-terlambat';
                                $statusFilter = 'terlambat';
                            } else {
                                $statusLabel = 'Belum Dikembalikan';
                                $statusClass = 'status-belum';
                                $statusFilter = 'belum';
                            }
                        @endphp

                        <tr
                            class="return-row"
                            data-name="{{ strtolower($penyewaan->nama_penyewa . ' ' . $namaAlat) }}"
                            data-status="{{ $statusFilter }}"
                        >

                            <td class="number-cell">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $penyewaan->nama_penyewa }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-phone">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $penyewaan->no_hp }}
                                </span>
                            </td>

                            <td>
                                <span class="product-name">
                                    {{ $namaAlat }}
                                </span>
                            </td>

                            <td>
                                {{ $penyewaan->tanggal_sewa->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $penyewaan->tanggal_kembali->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="quantity">
                                    {{ $penyewaan->jumlah }} unit
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.pengembalian.show', $penyewaan->id) }}"
                                    class="btn-detail"
                                >
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h6>Belum Ada Data Pengembalian</h6>
                                <p>Data penyewaan yang sudah disetujui akan muncul di halaman ini.</p>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display:none">
                        <td colspan="9" class="empty-state">
                            <i class="bi bi-search"></i>
                            <h6>Data Tidak Ditemukan</h6>
                            <p>Coba gunakan kata kunci atau status yang berbeda.</p>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            <span id="resultCount">
                Menampilkan {{ $totalPengembalian }} dari {{ $totalPengembalian }} data
            </span>

            <span>
                <i class="bi bi-shield-check me-1"></i>
                Data pengembalian OutdoorRent
            </span>
        </div>

    </section>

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
    const rows = document.querySelectorAll('.return-row');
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
            ' dari ' + rows.length + ' data';
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);

});
</script>
@endpush