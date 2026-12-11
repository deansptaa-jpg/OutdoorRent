@extends('admin.layouts.app')

@section('title', 'Laporan Keuangan')

@section('breadcrumb')
    Laporan Keuangan
@endsection

@push('styles')
<style>
    .finance-page {
        --finance-primary: #012d1d;
        --finance-green: #2c694e;
        --finance-background: #eef5ee;
        --finance-text: #17251c;
        --finance-muted: #7b897f;
        --finance-border: #e5ece5;
        font-family: 'DM Sans', sans-serif;
        color: var(--finance-text);
    }

    .finance-page * {
        box-sizing: border-box;
    }

    .finance-page .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 27px;
    }

    .finance-page .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 10px;
        border-radius: 20px;
        background: #dcefe2;
        color: #245c3d;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .finance-page .eyebrow-dot {
        width: 6px;
        height: 6px;
        background: #2c8051;
        border-radius: 50%;
    }

    .finance-page .page-heading h1 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .finance-page .page-heading p {
        margin: 0;
        color: var(--finance-muted);
        font-size: 13px;
    }

    .finance-page .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .finance-page .stat-card,
    .finance-page .panel {
        background: white;
        border: 1px solid var(--finance-border);
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(25,55,35,.025);
    }

    .finance-page .stat-card {
        padding: 19px;
        min-width: 0;
    }

    .finance-page .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    .finance-page .stat-label {
        color: var(--finance-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .finance-page .stat-icon {
        width: 35px;
        height: 35px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #eaf2eb;
        color: var(--finance-green);
        font-size: 17px;
        flex-shrink: 0;
    }

    .finance-page .stat-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 21px;
        line-height: 1.4;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .finance-page .stat-description {
        margin-top: 7px;
        color: var(--finance-muted);
        font-size: 10px;
    }

    .finance-page .stat-card.income {
        border-left: 4px solid #2c8051;
    }

    .finance-page .stat-card.expense {
        border-left: 4px solid #dc8b43;
    }

    .finance-page .stat-card.net {
        border-left: 4px solid #2877a7;
    }

    .finance-page .stat-card.transaction {
        border-left: 4px solid #789477;
    }

    .finance-page .panel {
        margin-bottom: 22px;
        overflow: hidden;
    }

    .finance-page .panel-heading {
        padding: 20px 23px;
        border-bottom: 1px solid var(--finance-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .finance-page .panel-heading h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
    }

    .finance-page .panel-heading p {
        margin: 5px 0 0;
        color: var(--finance-muted);
        font-size: 11px;
    }

    .finance-page .badge-income,
    .finance-page .badge-expense,
    .finance-page .badge-net {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .finance-page .badge-income {
        background: #e5f4e9;
        color: #276340;
    }

    .finance-page .badge-expense {
        background: #fff0df;
        color: #a45d1c;
    }

    .finance-page .badge-net {
        background: #e5f0fa;
        color: #28618a;
    }

    .finance-page .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 12px;
        padding: 18px 23px;
        background: #fcfdfc;
    }

    .finance-page .form-group {
        flex: 1;
        min-width: 160px;
    }

    .finance-page .form-group label {
        display: block;
        margin-bottom: 7px;
        color: var(--finance-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .finance-page .form-control {
        min-height: 39px;
        border-color: var(--finance-border);
        background: #f8faf8;
        font-size: 12px;
    }

    .finance-page .btn-green {
        min-height: 39px;
        padding: 9px 16px;
        border: 0;
        border-radius: 8px;
        background: #1b4332;
        color: white;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .finance-page .btn-green:hover {
        background: #012d1d;
        color: white;
    }

    .finance-page .btn-light-green {
        min-height: 39px;
        padding: 9px 14px;
        border: 1px solid var(--finance-border);
        border-radius: 8px;
        background: white;
        color: #1b4332;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .finance-page .chart-container {
        height: 310px;
        padding: 20px 23px;
    }

    .finance-page .table-responsive {
        padding: 0 15px;
    }

    .finance-page .table {
        margin: 0;
        min-width: 650px;
    }

    .finance-page .table thead th {
        padding: 15px 12px;
        border-bottom: 1px solid var(--finance-border);
        color: #89958b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .finance-page .table tbody td {
        padding: 14px 12px;
        border-color: #edf1ed;
        color: #536057;
        font-size: 11px;
        vertical-align: middle;
    }

    .finance-page .table tbody tr:hover {
        background: #f9fcf9;
    }

    .finance-page .price {
        color: var(--finance-text);
        font-weight: 800;
        white-space: nowrap;
    }

    .finance-page .empty-state {
        padding: 35px 20px !important;
        text-align: center;
        color: var(--finance-muted) !important;
    }

    .finance-page .empty-state i {
        display: block;
        margin-bottom: 9px;
        font-size: 30px;
        color: #a8b8aa;
    }

    .finance-page .page-footer {
        padding: 20px 0 5px;
        color: #9aa69c;
        text-align: center;
        font-size: 10px;
    }

    @media(max-width:1200px) {
        .finance-page .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:650px) {
        .finance-page .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .finance-page .page-heading h1 {
            font-size: 22px;
        }

        .finance-page .stats-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .finance-page .stat-card {
            padding: 14px;
        }

        .finance-page .stat-number {
            font-size: 19px;
        }

        .finance-page .panel-heading {
            padding: 17px;
        }

        .finance-page .filter-form {
            padding: 16px;
        }

        .finance-page .chart-container {
            height: 260px;
            padding: 15px;
        }
    }

    @media print {
        .finance-page .no-print {
            display: none !important;
        }

        .finance-page .stats-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .finance-page .panel,
        .finance-page .stat-card {
            box-shadow: none;
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')

<div class="finance-page">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger no-print">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="page-heading">

        <div>
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Manajemen Keuangan
            </div>

            <h1>Laporan Keuangan</h1>

            <p>Pantau pemasukan, pengeluaran, dan pendapatan bersih OutdoorRent.</p>
        </div>

        <button onclick="window.print()" class="btn-green no-print">
            <i class="bi bi-printer"></i>
            Cetak Laporan
        </button>

    </div>

    {{-- STATISTICS --}}
    <section class="stats-grid">

        <div class="stat-card income">
            <div class="stat-top">
                <span class="stat-label">Total Pemasukan</span>
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>

            <div class="stat-number">
                Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Pembayaran yang sudah lunas
            </div>
        </div>

        <div class="stat-card expense">
            <div class="stat-top">
                <span class="stat-label">Total Pengeluaran</span>
                <div class="stat-icon">
                    <i class="bi bi-cart-dash"></i>
                </div>
            </div>

            <div class="stat-number">
                Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                {{ $jumlahPengeluaran }} data pengeluaran tercatat
            </div>
        </div>

        <div class="stat-card net">
            <div class="stat-top">
                <span class="stat-label">Pendapatan Bersih</span>
                <div class="stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>

            <div class="stat-number">
                Rp{{ number_format($pendapatanBersih, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Pemasukan dikurangi pengeluaran
            </div>
        </div>

        <div class="stat-card transaction">
            <div class="stat-top">
                <span class="stat-label">Jumlah Transaksi</span>
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>

            <div class="stat-number">
                {{ $jumlahTransaksi }}
            </div>

            <div class="stat-description">
                Pembayaran berhasil diverifikasi
            </div>
        </div>

    </section>

    {{-- FILTER --}}
    <section class="panel no-print">

        <div class="panel-heading">
            <div>
                <h5>Filter Laporan</h5>
                <p>Pilih periode untuk melihat pemasukan dan pengeluaran.</p>
            </div>

            <i class="bi bi-calendar-range fs-4 text-success"></i>
        </div>

        <form action="{{ route('admin.laporan-keuangan.index') }}"
              method="GET" class="filter-form">

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       class="form-control"
                       value="{{ $tanggalMulai }}">
            </div>

            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date"
                       name="tanggal_akhir"
                       class="form-control"
                       value="{{ $tanggalAkhir }}">
            </div>

            <button type="submit" class="btn-green">
                <i class="bi bi-funnel"></i>
                Terapkan Filter
            </button>

            <a href="{{ route('admin.laporan-keuangan.index') }}"
               class="btn-light-green">
                Reset
            </a>

        </form>

    </section>

    {{-- CHART --}}
    <section class="panel">

        <div class="panel-heading">
            <div>
                <h5>Grafik Keuangan</h5>
                <p>Perbandingan pemasukan dan pengeluaran selama enam bulan terakhir.</p>
            </div>

            <span class="badge-income">6 Bulan Terakhir</span>
        </div>

        <div class="chart-container">
            <canvas id="financeChart"></canvas>
        </div>

    </section>

    {{-- RIWAYAT PEMASUKAN --}}
    <section class="panel">

        <div class="panel-heading">
            <div>
                <h5>Riwayat Pemasukan</h5>
                <p>Daftar pembayaran penyewaan yang sudah lunas dan diverifikasi.</p>
            </div>

            <span class="badge-income">
                {{ $pemasukans->count() }} Transaksi
            </span>
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Verifikasi</th>
                        <th>Nama Penyewa</th>
                        <th>Nama Alat</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pemasukans as $pemasukan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $pemasukan->diverifikasi_at
                                    ? \Carbon\Carbon::parse($pemasukan->diverifikasi_at)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $pemasukan->penyewaan->nama_penyewa ?? '-' }}
                            </td>

                            <td>
                                {{ $pemasukan->penyewaan->alat->nama_alat ?? '-' }}
                            </td>

                            <td>
                                {{ $pemasukan->metode_pembayaran ?? '-' }}
                            </td>

                            <td class="price">
                                Rp{{ number_format($pemasukan->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge-income">Lunas</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-wallet"></i>
                                Belum ada pemasukan pada periode ini.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- RIWAYAT PENGELUARAN --}}
    <section class="panel">

        <div class="panel-heading">
            <div>
                <h5>Riwayat Pengeluaran</h5>
                <p>Daftar biaya operasional yang sudah dicatat oleh admin.</p>
            </div>

            <span class="badge-expense">
                {{ $pengeluarans->count() }} Pengeluaran
            </span>
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nama Pengeluaran</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengeluarans as $pengeluaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($pengeluaran->tanggal_pengeluaran)->format('d/m/Y') }}
                            </td>

                            <td>
                                <strong>{{ $pengeluaran->nama_pengeluaran }}</strong>
                            </td>

                            <td>
                                {{ $pengeluaran->keterangan ?? '-' }}
                            </td>

                            <td class="price">
                                Rp{{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-cart-x"></i>
                                Belum ada pengeluaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <footer class="page-footer">
        © {{ date('Y') }} OutdoorRent. Sistem Manajemen Penyewaan Peralatan Outdoor.
    </footer>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labels = @json($labelGrafik);
    const pemasukan = @json($grafikPemasukan);
    const pengeluaran = @json($grafikPengeluaran);

    const canvas = document.getElementById('financeChart');

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [
                {
                    label: 'Pemasukan',
                    data: pemasukan,
                    borderColor: '#2c8051',
                    backgroundColor: 'rgba(44,128,81,.08)',
                    fill: true,
                    tension: .35,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaran,
                    borderColor: '#dc8b43',
                    backgroundColor: 'rgba(220,139,67,.06)',
                    fill: false,
                    tension: .35,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6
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
                        padding: 20
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp' +
                                new Intl.NumberFormat('id-ID')
                                    .format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact'
                            }).format(value);
                        }
                    },

                    grid: {
                        color: '#edf1ed'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

@endpush