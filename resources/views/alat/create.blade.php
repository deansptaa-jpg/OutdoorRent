<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Alat - OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f2;
        }

        .main-card {
            max-width: 650px;
            border: none;
            border-radius: 15px;
        }

        .page-title {
            color: #234b35;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            color: #34483a;
        }

        .btn-success {
            background-color: #234b35;
            border-color: #234b35;
        }

        .btn-success:hover {
            background-color: #183725;
            border-color: #183725;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card shadow-sm mx-auto main-card">

        <div class="card-body p-4 p-md-5">

            <h3 class="page-title mb-2">
                Tambah Alat Outdoor
            </h3>

            <p class="text-secondary mb-4">
                Tambahkan perlengkapan outdoor ke katalog OutdoorRent.
            </p>

            {{-- Pesan kesalahan validasi --}}
            @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>Periksa kembali data berikut:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            {{-- Form tambah alat --}}
            <form action="{{ route('admin.alat.store') }}" method="POST">

                @csrf

                {{-- Nama alat --}}
                <div class="mb-3">

                    <label for="nama_alat" class="form-label">
                        Nama Alat
                    </label>

                    <input
                        type="text"
                        name="nama_alat"
                        id="nama_alat"
                        class="form-control"
                        placeholder="Contoh: Tenda Camping 2 Orang"
                        value="{{ old('nama_alat') }}"
                        required
                    >

                </div>

                {{-- Kategori --}}
                <div class="mb-3">

                    <label for="kategori" class="form-label">
                        Kategori
                    </label>

                    <select
                        name="kategori"
                        id="kategori"
                        class="form-select"
                        required
                    >

                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        @foreach ([
                            'Camping',
                            'Pendakian',
                            'Memasak',
                            'Penerangan',
                            'Perlengkapan Pendukung'
                        ] as $kategori)

                            <option
                                value="{{ $kategori }}"
                                @selected(old('kategori') == $kategori)
                            >
                                {{ $kategori }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">

                    <label for="deskripsi" class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Jelaskan fungsi dan kegunaan alat..."
                    >{{ old('deskripsi') }}</textarea>

                </div>

                {{-- Harga sewa --}}
                <div class="mb-3">

                    <label for="harga_sewa" class="form-label">
                        Harga Sewa per Hari (Rp)
                    </label>

                    <input
                        type="number"
                        name="harga_sewa"
                        id="harga_sewa"
                        class="form-control"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 35000"
                        value="{{ old('harga_sewa') }}"
                        required
                    >

                </div>

                {{-- Stok --}}
                <div class="mb-4">

                    <label for="stok" class="form-label">
                        Stok Alat
                    </label>

                    <input
                        type="number"
                        name="stok"
                        id="stok"
                        class="form-control"
                        min="0"
                        placeholder="Contoh: 5"
                        value="{{ old('stok', 0) }}"
                        required
                    >

                </div>

                {{-- Tombol --}}
                <div class="d-flex flex-wrap gap-2">

                    <button
                        type="submit"
                        class="btn btn-success px-4"
                    >
                        Simpan Alat
                    </button>

                    <a
                        href="{{ route('admin.alat.index') }}"
                        class="btn btn-secondary px-4"
                    >
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>