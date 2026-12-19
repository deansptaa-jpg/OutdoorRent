@extends('admin.layouts.app')

@section('title', 'Detail Pengembalian')

@section('breadcrumb')
    Detail Pengembalian
@endsection

@push('styles')
<style>
    .return-detail {
        font-family: 'DM Sans', sans-serif;
        color: #17251c;
    }

    .return-detail .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .return-detail .page-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .return-detail .page-subtitle {
        color: #7b897f;
        font-size: 14px;
        margin: 0;
    }

    .return-detail .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid #e5ece5;
        border-radius: 10px;
        color: #1b4332;
        background: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }

    .return-detail .back-btn:hover {
        background: #f5f9f5;
    }

    .return-detail .detail-card {
        background: #fff;
        border: 1px solid #e5ece5;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .return-detail .card-heading {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #1b4332;
    }

    .return-detail .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .return-detail .info-item small {
        display: block;
        color: #7b897f;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .return-detail .info-item strong {
        font-size: 14px;
        font-weight: 600;
        color: #17251c;
    }

    .return-detail .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #fff4df;
        color: #a66a00;
    }

    .return-detail .status-badge.returned {
        background: #e4f5e9;
        color: #237344;
    }

    .return-detail .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #34483a;
        margin-bottom: 8px;
    }

    .return-detail .form-control,
    .return-detail .form-select {
        border: 1px solid #e0e8e0;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 13px;
    }

    .return-detail .form-control:focus,
    .return-detail .form-select:focus {
        border-color: #2c694e;
        box-shadow: 0 0 0 3px rgba(44, 105, 78, .1);
    }

    .return-detail .submit-btn {
        border: none;
        background: #1b4332;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
    }

    .return-detail .submit-btn:hover {
        background: #2c694e;
    }

    .return-detail .submit-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .return-detail .alert-info {
        background: #f0f7f2;
        border: 1px solid #dcebe0;
        color: #1b4332;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 576px) {
        .return-detail .info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .return-detail .page-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="return-detail">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h4 class="page-title">Detail Pengembalian</h4>
            <p class="page-subtitle">
                Informasi penyewaan dan konfirmasi pengembalian peralatan.
            </p>
        </div>

        <a href="{{ route('admin.pengembalian.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- DETAIL PENYEWAAN --}}
    <div class="detail-card">
        <h5 class="card-heading">
            <i class="bi bi-person-circle me-2"></i>
            Informasi Penyewa
        </h5>

        <div class="info-grid">
            <div class="info-item">
                <small>Nama Penyewa</small>
                <strong>{{ $penyewaan->nama_penyewa }}</strong>
            </div>

            <div class="info-item">
                <small>Nomor HP</small>
                <strong>{{ $penyewaan->no_hp }}</strong>
            </div>

            <div class="info-item">
                <small>Tanggal Penyewaan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y') }}
                </strong>
            </div>

            <div class="info-item">
                <small>Batas Pengembalian</small>
                <strong>
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali)->format('d M Y') }}
                </strong>
            </div>
        </div>
    </div>

    {{-- DETAIL ALAT --}}
    <div class="detail-card">
        <h5 class="card-heading">
            <i class="bi bi-backpack me-2"></i>
            Informasi Peralatan
        </h5>

        <div class="info-grid">
            <div class="info-item">
                <small>Nama Peralatan</small>
                <strong>{{ $penyewaan->alat->nama_alat ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <small>Jumlah Disewa</small>
                <strong>{{ $penyewaan->jumlah }} unit</strong>
            </div>

            <div class="info-item">
                <small>Total Biaya</small>
                <strong>
                    Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                </strong>
            </div>

            <div class="info-item">
                <small>Status Pembayaran</small>
                <strong>
                    {{ ucfirst(str_replace('_', ' ', $penyewaan->pembayaran->status ?? 'belum_dibayar')) }}
                </strong>
            </div>
        </div>
    </div>

    {{-- STATUS PENGEMBALIAN --}}
    <div class="detail-card">
        <h5 class="card-heading">
            <i class="bi bi-box-seam me-2"></i>
            Status Pengembalian
        </h5>

        @if($penyewaan->status_pengembalian === 'sudah_dikembalikan')

            <div class="alert alert-success mb-3">
                <strong>
                    <i class="bi bi-check-circle me-1"></i>
                    Peralatan sudah dikembalikan.
                </strong>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <small>Tanggal Pengembalian Aktual</small>
                    <strong>
                        {{ $penyewaan->tanggal_pengembalian_aktual
                            ? \Carbon\Carbon::parse($penyewaan->tanggal_pengembalian_aktual)->format('d M Y H:i')
                            : '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Kondisi Peralatan</small>
                    <strong>
                        {{ ucfirst($penyewaan->kondisi_pengembalian ?? '-') }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Catatan Admin</small>
                    <strong>{{ $penyewaan->catatan_pengembalian ?: '-' }}</strong>
                </div>
            </div>

        @else

            <div class="alert-info alert mb-4 p-3">
                <i class="bi bi-info-circle me-2"></i>
                Peralatan belum dikonfirmasi dikembalikan. Periksa kondisi fisik alat sebelum melakukan konfirmasi.
            </div>

            <form action="{{ route('admin.pengembalian.konfirmasi', $penyewaan->id) }}"
                  method="POST"
                  onsubmit="return confirm('Apakah kamu yakin ingin mengonfirmasi pengembalian peralatan ini?')">

                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="kondisi_pengembalian" class="form-label">
                        Kondisi Peralatan <span class="text-danger">*</span>
                    </label>

                    <select name="kondisi_pengembalian"
                            id="kondisi_pengembalian"
                            class="form-select @error('kondisi_pengembalian') is-invalid @enderror"
                            required>
                        <option value="">Pilih kondisi peralatan</option>
                        <option value="baik" {{ old('kondisi_pengembalian') == 'baik' ? 'selected' : '' }}>
                            Baik
                        </option>
                        <option value="rusak" {{ old('kondisi_pengembalian') == 'rusak' ? 'selected' : '' }}>
                            Rusak
                        </option>
                        <option value="hilang" {{ old('kondisi_pengembalian') == 'hilang' ? 'selected' : '' }}>
                            Hilang
                        </option>
                    </select>

                    @error('kondisi_pengembalian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="catatan_pengembalian" class="form-label">
                        Catatan Pengembalian
                    </label>

                    <textarea name="catatan_pengembalian"
                              id="catatan_pengembalian"
                              rows="4"
                              class="form-control @error('catatan_pengembalian') is-invalid @enderror"
                              placeholder="Tambahkan catatan jika terdapat kerusakan atau kondisi khusus...">{{ old('catatan_pengembalian') }}</textarea>

                    @error('catatan_pengembalian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    <i class="bi bi-check-circle me-1"></i>
                    Konfirmasi Pengembalian
                </button>

            </form>

        @endif
    </div>

</div>
@endsection