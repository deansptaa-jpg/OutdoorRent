<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Pemesanan - OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f2;
        }

        .navbar {
            background-color: #234b35;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('alat.index') }}">
            OutdoorRent
        </a>

        <a href="{{ route('alat.index') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Katalog
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h3 class="fw-bold mb-2">Form Pemesanan</h3>

                    <p class="text-muted mb-4">
                        Lengkapi data berikut untuk menyewa alat outdoor.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data kamu:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-success">
                        <h5 class="fw-bold mb-2">{{ $alat->nama_alat }}</h5>

                        <div>
                            Harga sewa:
                            <strong>
                                Rp{{ number_format($alat->harga_sewa, 0, ',', '.') }}/hari
                            </strong>
                        </div>

                        <div>
                            Stok tersedia:
                            <strong>{{ $alat->stok }} unit</strong>
                        </div>
                    </div>

                    <form action="{{ route('penyewaan.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="alat_id"
                               value="{{ $alat->id }}">

                        <div class="mb-3">
                            <label for="nama_penyewa" class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   id="nama_penyewa"
                                   name="nama_penyewa"
                                   class="form-control"
                                   value="{{ old('nama_penyewa') }}"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">
                                Nomor HP
                            </label>

                            <input type="tel"
                                   id="no_hp"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp') }}"
                                   maxlength="20"
                                   placeholder="Contoh: 081234567890"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="foto_ktp" class="form-label">
                                Foto KTP
                            </label>

                            <input type="file"
                                   id="foto_ktp"
                                   name="foto_ktp"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   required>

                            <div class="form-text">
                                Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_sewa" class="form-label">
                                    Tanggal Mulai Sewa
                                </label>

                                <input type="date"
                                       id="tanggal_sewa"
                                       name="tanggal_sewa"
                                       class="form-control"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('tanggal_sewa') }}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali" class="form-label">
                                    Tanggal Kembali
                                </label>

                                <input type="date"
                                       id="tanggal_kembali"
                                       name="tanggal_kembali"
                                       class="form-control"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       value="{{ old('tanggal_kembali') }}"
                                       required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jumlah" class="form-label">
                                Jumlah Alat
                            </label>

                            <input type="number"
                                   id="jumlah"
                                   name="jumlah"
                                   class="form-control"
                                   min="1"
                                   max="{{ $alat->stok }}"
                                   value="{{ old('jumlah', 1) }}"
                                   required>

                            <div class="form-text">
                                Jumlah tidak boleh melebihi stok yang tersedia.
                            </div>
                        </div>

                        <div class="alert alert-warning small">
                            <strong>Perhatian:</strong>
                            Data KTP merupakan informasi pribadi. Unggah hanya
                            jika diperlukan untuk proses penyewaan dan pastikan
                            data tersebut disimpan dengan aman.
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            Kirim Pemesanan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>