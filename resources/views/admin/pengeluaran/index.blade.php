@extends('admin.layouts.app')

@section('title', 'Data Pengeluaran | OutdoorRent')
@section('breadcrumb', 'Data Pengeluaran')

@push('styles')
<style>
    .expense-page {
        font-family: 'DM Sans', sans-serif;
    }

    .expense-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 27px;
    }

    .expense-page .page-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 5px;
        color: var(--text);
    }

    .expense-page .page-description {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    .expense-page .btn-add {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .expense-page .btn-add:hover {
        background: var(--secondary);
        color: white;
    }

    .expense-page .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 20px;
        height: 100%;
    }

    .expense-page .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .expense-page .stat-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .expense-page .stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: #e9f3ec;
        color: var(--secondary);
        font-size: 19px;
    }

    .expense-page .stat-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: var(--text);
        margin: 0;
    }

    .expense-page .stat-note {
        color: var(--muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .expense-page .content-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
        margin-top: 25px;
        overflow: hidden;
    }

    .expense-page .card-heading {
        padding: 21px 23px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .expense-page .card-heading h5 {
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .expense-page .card-heading p {
        font-size: 11px;
        color: var(--muted);
        margin: 4px 0 0;
    }

    .expense-page .search-box {
        position: relative;
        width: 240px;
    }

    .expense-page .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
    }

    .expense-page .search-box input {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 9px 12px 9px 34px;
        font-size: 12px;
        outline: none;
    }

    .expense-page .search-box input:focus {
        border-color: var(--secondary);
    }

    .expense-page .table {
        margin: 0;
        vertical-align: middle;
    }

    .expense-page .table thead th {
        background: #f7faf7;
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .expense-page .table tbody td {
        padding: 15px 18px;
        border-color: #edf1ed;
        font-size: 12px;
        color: var(--text);
    }

    .expense-page .expense-name {
        font-weight: 700;
        font-size: 12px;
    }

    .expense-page .expense-description {
        color: var(--muted);
        font-size: 10px;
        margin-top: 4px;
        max-width: 230px;
    }

    .expense-page .amount {
        color: #b45309;
        font-weight: 800;
        white-space: nowrap;
    }

    .expense-page .date-badge {
        display: inline-block;
        background: #f1f6f1;
        color: #45644e;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .expense-page .action-btn {
        width: 31px;
        height: 31px;
        border: 1px solid var(--border);
        background: white;
        border-radius: 7px;
        display: inline-grid;
        place-items: center;
        color: var(--text);
        transition: .2s;
    }

    .expense-page .action-btn:hover {
        background: #eef5ee;
        color: var(--primary);
    }

    .expense-page .action-btn.delete {
        color: #dc3545;
    }

    .expense-page .action-btn.delete:hover {
        background: #fff0f0;
    }

    .expense-page .empty-state {
        padding: 55px 20px;
        text-align: center;
        color: var(--muted);
    }

    .expense-page .empty-state i {
        font-size: 35px;
        color: #a7b9aa;
    }

    .expense-page .empty-state h6 {
        margin-top: 12px;
        color: var(--text);
        font-weight: 800;
    }

    .expense-page .modal-content {
        border: none;
        border-radius: 13px;
        overflow: hidden;
    }

    .expense-page .modal-header {
        background: var(--primary);
        color: white;
        padding: 19px 22px;
    }

    .expense-page .modal-title {
        font-size: 15px;
        font-weight: 800;
    }

    .expense-page .modal-header .btn-close {
        filter: invert(1);
    }

    .expense-page .form-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text);
    }

    .expense-page .form-control {
        font-size: 12px;
        padding: 10px 12px;
        border-color: var(--border);
        border-radius: 8px;
    }

    .expense-page .form-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(44,105,78,.1);
    }

    .expense-page .btn-save {
        background: var(--primary);
        color: white;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 12px;
        font-weight: 700;
    }

    .expense-page .btn-save:hover {
        background: var(--secondary);
        color: white;
    }

    .expense-page .alert {
        font-size: 12px;
        border-radius: 9px;
    }

    @media(max-width: 767px) {
        .expense-page .page-header,
        .expense-page .card-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .expense-page .search-box {
            width: 100%;
        }

        .expense-page .page-title {
            font-size: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="expense-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Pengeluaran</h1>
            <p class="page-description">
                Kelola dan catat seluruh pengeluaran operasional OutdoorRent.
            </p>
        </div>

        <button type="button" class="btn btn-add"
            data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Pengeluaran
        </button>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Pengeluaran</span>
                    <div class="stat-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                <h3 class="stat-value">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </h3>

                <div class="stat-note">Akumulasi seluruh pengeluaran</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pengeluaran Bulan Ini</span>
                    <div class="stat-icon">
                        <i class="bi bi-calendar-month"></i>
                    </div>
                </div>

                <h3 class="stat-value">
                    Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}
                </h3>

                <div class="stat-note">
                    {{ now()->translatedFormat('F Y') }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Jumlah Catatan</span>
                    <div class="stat-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                </div>

                <h3 class="stat-value">{{ $jumlahPengeluaran }}</h3>

                <div class="stat-note">Total data pengeluaran tercatat</div>
            </div>
        </div>

    </div>

    {{-- TABEL PENGELUARAN --}}
    <div class="content-card">

        <div class="card-heading">
            <div>
                <h5>Riwayat Pengeluaran</h5>
                <p>Daftar seluruh pengeluaran operasional.</p>
            </div>

            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchPengeluaran"
                    placeholder="Cari pengeluaran...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelPengeluaran">

                    @forelse($pengeluarans as $index => $pengeluaran)
                        <tr class="expense-row">
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="expense-name">
                                    {{ $pengeluaran->nama_pengeluaran }}
                                </div>
                            </td>

                            <td>
                                <span class="date-badge">
                                    {{ \Carbon\Carbon::parse($pengeluaran->tanggal_pengeluaran)->translatedFormat('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <div class="expense-description">
                                    {{ $pengeluaran->keterangan ?: '-' }}
                                </div>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- EDIT --}}
                                    <button type="button"
                                        class="action-btn"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit"
                                        data-id="{{ $pengeluaran->id }}"
                                        data-nama="{{ $pengeluaran->nama_pengeluaran }}"
                                        data-jumlah="{{ $pengeluaran->jumlah }}"
                                        data-tanggal="{{ \Carbon\Carbon::parse($pengeluaran->tanggal_pengeluaran)->format('Y-m-d') }}"
                                        data-keterangan="{{ $pengeluaran->keterangan }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('admin.pengeluaran.destroy', $pengeluaran->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="action-btn delete"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyData">
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-wallet"></i>
                                    <h6>Belum Ada Pengeluaran</h6>
                                    <p class="mb-0">
                                        Silakan tambahkan data pengeluaran operasional.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-search"></i>
                                <h6>Data Tidak Ditemukan</h6>
                                <p class="mb-0">Coba gunakan kata pencarian lain.</p>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Pengeluaran
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('admin.pengeluaran.store') }}" method="POST">
                    @csrf

                    <div class="modal-body p-4">

                        <div class="mb-3">
                            <label class="form-label">Nama Pengeluaran</label>
                            <input type="text" name="nama_pengeluaran"
                                class="form-control" required
                                placeholder="Contoh: Perawatan tenda">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pengeluaran</label>
                            <input type="number" name="jumlah"
                                class="form-control" min="1" step="0.01"
                                required placeholder="Masukkan nominal">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pengeluaran</label>
                            <input type="date" name="tanggal_pengeluaran"
                                class="form-control" required
                                value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control"
                                rows="3"
                                placeholder="Tambahkan keterangan jika diperlukan"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light btn-sm"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan Pengeluaran
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Pengeluaran
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <form id="formEdit" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body p-4">

                        <div class="mb-3">
                            <label class="form-label">Nama Pengeluaran</label>
                            <input type="text" name="nama_pengeluaran"
                                id="editNama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pengeluaran</label>
                            <input type="number" name="jumlah"
                                id="editJumlah" class="form-control"
                                min="1" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pengeluaran</label>
                            <input type="date" name="tanggal_pengeluaran"
                                id="editTanggal" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="editKeterangan"
                                class="form-control" rows="3"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light btn-sm"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // PENCARIAN DATA
    document.getElementById('searchPengeluaran').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('.expense-row');
        const noResult = document.getElementById('noSearchResult');

        let visible = 0;

        rows.forEach(row => {
            const match = row.innerText.toLowerCase().includes(keyword);

            row.style.display = match ? '' : 'none';

            if (match) visible++;
        });

        if (noResult) {
            noResult.style.display = visible === 0 && rows.length > 0 ? '' : 'none';
        }
    });

    // ISI FORM EDIT
    const modalEdit = document.getElementById('modalEdit');

    modalEdit.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const jumlah = button.getAttribute('data-jumlah');
        const tanggal = button.getAttribute('data-tanggal');
        const keterangan = button.getAttribute('data-keterangan');

        document.getElementById('formEdit').action =
            "{{ url('admin/pengeluaran') }}/" + id;

        document.getElementById('editNama').value = nama;
        document.getElementById('editJumlah').value = jumlah;
        document.getElementById('editTanggal').value = tanggal;
        document.getElementById('editKeterangan').value = keterangan || '';
    });
</script>
@endpush