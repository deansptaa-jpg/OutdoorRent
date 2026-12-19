@extends('admin.layouts.app')

@section('title', 'Dashboard | OutdoorRent')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>
    .dashboard-page {
        font-family: 'DM Sans', sans-serif;
        color: #26372d;
    }

    :root {
        --dash-green: #174b35;
        --dash-green-light: #eaf3ed;
        --dash-text: #26372d;
        --dash-muted: #8a968e;
        --dash-border: #e9eee9;
        --dash-bg: #f8faf8;
    }

    /* HEADER */

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .header-content h3 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.8px;
        color: #172b20;
        margin-bottom: 7px;
    }

    .header-content p {
        color: var(--dash-muted);
        font-size: 13px;
        margin: 0;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .date-display {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 15px;
        background: white;
        border: 1px solid var(--dash-border);
        border-radius: 10px;
        color: #526258;
        font-size: 12px;
        font-weight: 600;
    }

    .date-display i {
        font-size: 16px;
        color: var(--dash-green);
    }

    /* SECTION */

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .section-heading h6 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 800;
        color: #26372d;
        margin: 0;
    }

    .section-heading span {
        font-size: 11px;
        color: var(--dash-muted);
    }

    /* STATISTIC CARDS */

    .stat-card {
        position: relative;
        background: #fff;
        border: 1px solid var(--dash-border);
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        overflow: hidden;
        transition: all .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(25, 60, 38, .07);
        border-color: #d9e7dc;
    }

    .stat-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 21px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-icon.green {
        color: #267849;
        background: #e9f5ed;
    }

    .stat-icon.blue {
        color: #3974b9;
        background: #edf3fb;
    }

    .stat-icon.orange {
        color: #c88735;
        background: #fff5e8;
    }

    .stat-icon.purple {
        color: #8061b5;
        background: #f2edfa;
    }

    .stat-icon.red {
        color: #c75b5b;
        background: #fff0f0;
    }

    .stat-icon.teal {
        color: #29948c;
        background: #e9f7f5;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #849087;
        margin-bottom: 8px;
    }

    .stat-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.7px;
        color: #1b3022;
        line-height: 1.3;
    }

    .stat-description {
        font-size: 11px;
        color: #a0aaa2;
        margin-top: 7px;
    }

    /* FINANCIAL CARDS */

    .financial-card {
        position: relative;
        background: white;
        border: 1px solid var(--dash-border);
        border-radius: 14px;
        padding: 21px;
        height: 100%;
        overflow: hidden;
    }

    .financial-card::after {
        content: '';
        position: absolute;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        right: -30px;
        top: -30px;
        background: var(--card-decoration, #eaf3ed);
        opacity: .65;
    }

    .financial-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 18px;
        position: relative;
        z-index: 1;
    }

    .financial-label {
        color: #89948c;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .financial-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: #203529;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
    }

    .financial-description {
        font-size: 11px;
        color: #a0aaa2;
        margin-top: 7px;
    }

    /* PANELS */

    .dashboard-panel {
        background: white;
        border: 1px solid var(--dash-border);
        border-radius: 14px;
        padding: 22px;
        height: 100%;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .panel-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 800;
        color: #26372d;
        margin: 0;
    }

    .panel-subtitle {
        font-size: 11px;
        color: #9aa49d;
        margin-top: 5px;
    }

    .panel-link {
        text-decoration: none;
        color: #28764a;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .panel-link:hover {
        color: #174b35;
    }

    /* CHART */

    .chart-container {
        height: 285px;
        position: relative;
    }

    /* INVENTORY SUMMARY */

    .inventory-summary {
        display: flex;
        flex-direction: column;
    }

    .inventory-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #eff2ef;
    }

    .inventory-item:last-child {
        border-bottom: none;
    }

    .inventory-info {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #68766c;
        font-size: 12px;
        font-weight: 600;
    }

    .inventory-indicator {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .inventory-number {
        color: #273b2e;
        font-size: 13px;
        font-weight: 800;
    }

    /* RETURN SUMMARY */

    .return-card {
        background: #fff;
        border: 1px solid var(--dash-border);
        border-radius: 14px;
        padding: 21px;
        height: 100%;
    }

    .return-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 25px;
        font-weight: 800;
        color: #26372d;
        margin-top: 15px;
    }

    .return-label {
        font-size: 12px;
        font-weight: 600;
        color: #87938a;
    }

    .return-indicator {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
    }

    /* TABLE */

    .table-dashboard {
        font-size: 12px;
        margin-bottom: 0;
    }

    .table-dashboard thead th {
        background: #f8faf8;
        color: #87938a;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 15px;
        border-bottom: 1px solid #e9eee9;
        white-space: nowrap;
    }

    .table-dashboard tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #657269;
        border-bottom: 1px solid #f0f3f0;
    }

    .table-dashboard tbody tr:last-child td {
        border-bottom: none;
    }

    .table-dashboard tbody tr:hover {
        background: #fbfdfb;
    }

    .customer-name {
        color: #293d30;
        font-weight: 700;
        font-size: 12px;
    }

    .table-index {
        color: #a0aaa2;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff5e5;
        color: #bd812c;
    }

    .status-disetujui {
        background: #eaf5ed;
        color: #287849;
    }

    .status-ditolak {
        background: #fff0f0;
        color: #c25656;
    }

    .status-lainnya {
        background: #f0f2f0;
        color: #68746b;
    }

    .empty-data {
        text-align: center;
        padding: 40px 10px !important;
        color: #a0aaa2 !important;
    }

    .empty-data i {
        display: block;
        font-size: 27px;
        margin-bottom: 9px;
    }

    /* RESPONSIVE */

    @media(max-width: 768px) {
        .header-content h3 {
            font-size: 21px;
        }

        .stat-value {
            font-size: 22px;
        }

        .financial-value {
            font-size: 19px;
        }

        .dashboard-panel {
            padding: 17px;
        }

        .chart-container {
            height: 240px;
        }
    }
</style>
@endpush


@section('content')

<div class="dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-header">

        <div class="header-content">
            <h3>Dashboard</h3>
            <p>Selamat datang kembali. Berikut ringkasan aktivitas OutdoorRent.</p>
        </div>

        <div class="header-right">
            <div class="date-display">
                <i class="bi bi-calendar3"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

    </div>


    {{-- RINGKASAN OPERASIONAL --}}
    <div class="section-heading">
        <h6>Ringkasan Operasional</h6>
        <span>Informasi aktivitas penyewaan</span>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">

                <div class="stat-card-top">
                    <div class="stat-icon green">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>

                <div class="stat-label">Total Jenis Peralatan</div>

                <div class="stat-value">
                    {{ number_format($totalAlat, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Jenis peralatan terdaftar
                </div>

            </div>
        </div>


        <div class="col-xl-3 col-md-6">
            <div class="stat-card">

                <div class="stat-card-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-stack"></i>
                    </div>
                </div>

                <div class="stat-label">Total Stok Peralatan</div>

                <div class="stat-value">
                    {{ number_format($totalStok, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Total unit stok yang tersedia
                </div>

            </div>
        </div>


        <div class="col-xl-3 col-md-6">
            <div class="stat-card">

                <div class="stat-card-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>

                <div class="stat-label">Penyewaan Menunggu</div>

                <div class="stat-value">
                    {{ number_format($penyewaanMenunggu, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Menunggu persetujuan admin
                </div>

            </div>
        </div>


        <div class="col-xl-3 col-md-6">
            <div class="stat-card">

                <div class="stat-card-top">
                    <div class="stat-icon purple">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>

                <div class="stat-label">Penyewaan Aktif</div>

                <div class="stat-value">
                    {{ number_format($penyewaanAktif, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Belum menyelesaikan pengembalian
                </div>

            </div>
        </div>

    </div>


    {{-- RINGKASAN KEUANGAN --}}
    <div class="section-heading">
        <h6>Ikhtisar Keuangan</h6>
        <span>Akumulasi transaksi keuangan</span>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-6">
            <div class="financial-card" style="--card-decoration:#e6f4e9;">

                <div class="financial-icon"
                    style="background:#eaf5ed;color:#287849;">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="financial-label">Total Pemasukan</div>

                <div class="financial-value">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </div>

                <div class="financial-description">
                    Pembayaran yang telah lunas
                </div>

            </div>
        </div>


        <div class="col-xl-4 col-md-6">
            <div class="financial-card" style="--card-decoration:#fff0ed;">

                <div class="financial-icon"
                    style="background:#fff0ed;color:#c75b5b;">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="financial-label">Total Pengeluaran</div>

                <div class="financial-value">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </div>

                <div class="financial-description">
                    Seluruh pengeluaran tercatat
                </div>

            </div>
        </div>


        <div class="col-xl-4 col-md-6">
            <div class="financial-card" style="--card-decoration:#e5f5f2;">

                <div class="financial-icon"
                    style="background:#e9f7f5;color:#29948c;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div class="financial-label">Pendapatan Bersih</div>

                <div class="financial-value">
                    Rp {{ number_format($pendapatanBersih, 0, ',', '.') }}
                </div>

                <div class="financial-description">
                    Pemasukan setelah dikurangi pengeluaran
                </div>

            </div>
        </div>

    </div>


    {{-- GRAFIK DAN RINGKASAN STOK --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-8">

            <div class="dashboard-panel">

                <div class="panel-header">

                    <div>
                        <h6 class="panel-title">Perkembangan Keuangan</h6>
                        <div class="panel-subtitle">
                            Perbandingan pemasukan dan pengeluaran
                        </div>
                    </div>

                    <span class="date-display">
                        <i class="bi bi-calendar-range"></i>
                        6 Bulan Terakhir
                    </span>

                </div>

                <div class="chart-container">
                    <canvas id="dashboardChart"></canvas>
                </div>

            </div>

        </div>


        <div class="col-xl-4">

            <div class="dashboard-panel">

                <div class="panel-header">
                    <div>
                        <h6 class="panel-title">Kondisi Persediaan</h6>
                        <div class="panel-subtitle">
                            Ringkasan stok peralatan
                        </div>
                    </div>

                    <i class="bi bi-box-seam"
                        style="font-size:19px;color:#789080;"></i>
                </div>


                <div class="inventory-summary">

                    <div class="inventory-item">

                        <div class="inventory-info">
                            <span class="inventory-indicator"
                                style="background:#29965a;"></span>
                            Stok tersedia
                        </div>

                        <div class="inventory-number">
                            {{ number_format($stokTersedia, 0, ',', '.') }} jenis
                        </div>

                    </div>


                    <div class="inventory-item">

                        <div class="inventory-info">
                            <span class="inventory-indicator"
                                style="background:#d65c5c;"></span>
                            Stok habis
                        </div>

                        <div class="inventory-number">
                            {{ number_format($stokHabis, 0, ',', '.') }} jenis
                        </div>

                    </div>


                    <div class="inventory-item">

                        <div class="inventory-info">
                            <span class="inventory-indicator"
                                style="background:#3975c6;"></span>
                            Total unit stok
                        </div>

                        <div class="inventory-number">
                            {{ number_format($totalStok, 0, ',', '.') }} unit
                        </div>

                    </div>


                    <div class="inventory-item">

                        <div class="inventory-info">
                            <span class="inventory-indicator"
                                style="background:#d68a2d;"></span>
                            Pengembalian terlambat
                        </div>

                        <div class="inventory-number">
                            {{ number_format($pengembalianTerlambat, 0, ',', '.') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- RINGKASAN PENGEMBALIAN --}}
    <div class="section-heading">
        <h6>Statistik Pengembalian</h6>

        <a href="{{ route('admin.pengembalian.index') }}"
            class="panel-link">
            Kelola Pengembalian
            <i class="bi bi-arrow-up-right ms-1"></i>
        </a>
    </div>


    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="return-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="return-label">
                        Kondisi Baik
                    </div>

                    <div class="return-indicator"
                        style="background:#eaf5ed;color:#287849;">
                        <i class="bi bi-check-circle"></i>
                    </div>

                </div>

                <div class="return-number">
                    {{ number_format($pengembalianBaik, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Peralatan kembali dalam kondisi baik
                </div>

            </div>
        </div>


        <div class="col-md-4">
            <div class="return-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="return-label">
                        Kondisi Rusak
                    </div>

                    <div class="return-indicator"
                        style="background:#fff5e8;color:#c88735;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                </div>

                <div class="return-number">
                    {{ number_format($pengembalianRusak, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Peralatan kembali dalam kondisi rusak
                </div>

            </div>
        </div>


        <div class="col-md-4">
            <div class="return-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="return-label">
                        Kondisi Hilang
                    </div>

                    <div class="return-indicator"
                        style="background:#fff0f0;color:#c75b5b;">
                        <i class="bi bi-x-circle"></i>
                    </div>

                </div>

                <div class="return-number">
                    {{ number_format($pengembalianHilang, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Peralatan tidak dikembalikan
                </div>

            </div>
        </div>

    </div>


    {{-- AKTIVITAS PENYEWAAN --}}
    <div class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h6 class="panel-title">Aktivitas Penyewaan Terbaru</h6>

                <div class="panel-subtitle">
                    Daftar transaksi penyewaan yang terakhir tercatat
                </div>
            </div>

            <a href="{{ route('admin.penyewaan.index') }}"
                class="panel-link">
                Lihat Semua
                <i class="bi bi-arrow-up-right ms-1"></i>
            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-dashboard">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penyewa</th>
                        <th>Peralatan</th>
                        <th>Tanggal Sewa</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($penyewaanTerbaru as $index => $penyewaan)

                        <tr>

                            <td>
                                <span class="table-index">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>


                            <td>
                                <div class="customer-name">
                                    {{ $penyewaan->nama_penyewa }}
                                </div>
                            </td>


                            <td>
                                {{ $penyewaan->alat->nama_alat ?? 'Alat tidak tersedia' }}
                            </td>


                            <td>
                                {{ $penyewaan->tanggal_sewa
                                    ? \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y')
                                    : '-' }}
                            </td>


                            <td style="font-weight:700;color:#344b3a;">
                                Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                            </td>


                            <td>

                                @if($penyewaan->status === 'menunggu')

                                    <span class="status-badge status-menunggu">
                                        <i class="bi bi-clock"></i>
                                        Menunggu
                                    </span>

                                @elseif($penyewaan->status === 'disetujui')

                                    <span class="status-badge status-disetujui">
                                        <i class="bi bi-check-circle"></i>
                                        Disetujui
                                    </span>

                                @elseif($penyewaan->status === 'ditolak')

                                    <span class="status-badge status-ditolak">
                                        <i class="bi bi-x-circle"></i>
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status-badge status-lainnya">
                                        {{ ucfirst($penyewaan->status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-data">
                                <i class="bi bi-inbox"></i>
                                Belum ada aktivitas penyewaan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const canvas = document.getElementById('dashboardChart');

        if (!canvas) return;

        new Chart(canvas, {

            type: 'bar',

            data: {
                labels: @json($labelGrafik),

                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($grafikPemasukan),

                        backgroundColor: '#287849',
                        borderRadius: 5,
                        borderSkipped: false,
                        maxBarThickness: 25
                    },

                    {
                        label: 'Pengeluaran',
                        data: @json($grafikPengeluaran),

                        backgroundColor: '#e5a15e',
                        borderRadius: 5,
                        borderSkipped: false,
                        maxBarThickness: 25
                    }
                ]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {

                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8,
                            boxHeight: 8,
                            padding: 22,

                            color: '#78857c',

                            font: {
                                family: 'DM Sans',
                                size: 11
                            }
                        }
                    },

                    tooltip: {

                        backgroundColor: '#173d2b',
                        padding: 12,
                        cornerRadius: 8,

                        titleFont: {
                            family: 'DM Sans',
                            size: 12
                        },

                        bodyFont: {
                            family: 'DM Sans',
                            size: 11
                        },

                        callbacks: {

                            label: function(context) {

                                return context.dataset.label + ': Rp ' +
                                    new Intl.NumberFormat('id-ID').format(context.raw);

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {
                            display: false
                        },

                        border: {
                            display: false
                        },

                        ticks: {
                            color: '#89958c',
                            font: {
                                family: 'DM Sans',
                                size: 11
                            }
                        }

                    },

                    y: {

                        beginAtZero: true,

                        border: {
                            display: false,
                            dash: [4, 4]
                        },

                        ticks: {

                            color: '#89958c',

                            font: {
                                family: 'DM Sans',
                                size: 10
                            },

                            callback: function(value) {

                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(value);

                            }

                        },

                        grid: {
                            color: '#edf1ed',
                            drawTicks: false
                        }

                    }

                }

            }

        });

    });
</script>

@endpush