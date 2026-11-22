<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Peralatan | OutdoorRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #234b35;
            --primary-dark: #193b29;
            --primary-soft: #edf4ee;
            --page: #f5f7f5;
            --surface: #ffffff;
            --text: #243329;
            --muted: #748177;
            --subtle: #9aa49c;
            --border: #e3e9e3;
            --danger: #c94f4f;
            --shadow: 0 12px 34px rgba(28, 54, 36, .055);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        .page-container {
            width: min(100% - 64px, 1380px);
            margin: 0 auto;
            padding: 44px 0 64px;
        }

        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 390px;
            gap: 26px;
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .panel-header {
            padding: 25px 30px 22px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(180deg, #fff 0%, #fcfdfc 100%);
        }

        .panel-header h5 {
            margin: 0 0 6px;
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.25px;
        }

        .panel-header p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .panel-body { padding: 30px; }

        .section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 23px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.15px;
            text-transform: uppercase;
        }

        .section-label::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .field-group { margin-bottom: 25px; }
        .field-group:last-child { margin-bottom: 0; }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #34463a;
            font-size: 13px;
            font-weight: 700;
        }

        .required { color: var(--danger); margin-left: 2px; }

        .form-control, .form-select {
            min-height: 49px;
            padding: 12px 15px;
            border: 1px solid #dce4dc;
            border-radius: 9px;
            background-color: #fff;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            box-shadow: none !important;
            transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease;
        }

        .form-control::placeholder { color: #a6b0a8; }

        .form-control:hover, .form-select:hover { border-color: #bdcbbf; }

        .form-control:focus, .form-select:focus {
            border-color: #6f9276;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(65, 111, 75, .09) !important;
        }

        textarea.form-control {
            min-height: 132px;
            line-height: 1.7;
            resize: vertical;
        }

        .field-hint {
            margin-top: 8px;
            color: var(--subtle);
            font-size: 11px;
            line-height: 1.6;
        }

        .field-divider {
            height: 1px;
            margin: 31px 0;
            border: 0;
            background: var(--border);
            opacity: 1;
        }

        .image-panel { position: sticky; top: 24px; }

        .image-upload {
            display: block;
            padding: 34px 20px;
            border: 1.5px dashed #c5d3c6;
            border-radius: 12px;
            background: #f9fbf9;
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .image-upload:hover, .image-upload.dragover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .image-upload-icon {
            display: flex;
            width: 58px;
            height: 58px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border: 1px solid #e0eae1;
            border-radius: 15px;
            background: #eef4ef;
            color: var(--primary);
            font-size: 25px;
        }

        .image-upload h6 {
            margin: 0 0 8px;
            color: #304337;
            font-size: 14px;
            font-weight: 700;
        }

        .image-upload p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .image-preview {
            display: block;
            width: 100%;
            height: 270px;
            margin-top: 18px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #f7f9f7;
            object-fit: contain;
        }

        .image-note {
            display: flex;
            gap: 8px;
            margin-top: 17px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .image-note i {
            flex: 0 0 auto;
            margin-top: 2px;
            color: #68866c;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 25px;
            padding: 20px 25px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .action-note {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .action-note i { color: #64836a; }

        .action-buttons { display: flex; gap: 11px; }

        .btn {
            min-height: 46px;
            padding: 11px 20px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            transition: .18s ease;
        }

        .btn-save {
            border: 1px solid var(--primary);
            background: var(--primary);
            color: #fff;
        }

        .btn-save:hover, .btn-save:focus {
            border-color: var(--primary-dark);
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-cancel {
            border: 1px solid #dfe6df;
            background: #fff;
            color: #536157;
        }

        .btn-cancel:hover {
            border-color: #c8d5c9;
            background: #f7faf7;
            color: var(--primary);
        }

        .alert {
            padding: 16px 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert ul { padding-left: 20px; }

        @media (max-width: 1000px) {
            .page-container { width: min(100% - 40px, 800px); }
            .form-layout { grid-template-columns: minmax(0, 1fr) 320px; gap: 18px; }
            .panel-header { padding: 22px 24px; }
            .panel-body { padding: 24px; }
        }

        @media (max-width: 760px) {
            .page-container { width: min(100% - 32px, 620px); padding: 28px 0 42px; }
            .form-layout { grid-template-columns: 1fr; }
            .image-panel { position: static; }
            .image-preview { height: 250px; }
        }

        @media (max-width: 520px) {
            .page-container { width: calc(100% - 24px); padding-top: 18px; }
            .panel { border-radius: 12px; }
            .panel-header { padding: 20px; }
            .panel-body { padding: 20px; }
            .field-group { margin-bottom: 21px; }
            .form-actions { flex-direction: column; align-items: stretch; padding: 18px; }
            .action-note { text-align: center; }
            .action-buttons { width: 100%; }
            .action-buttons .btn { flex: 1; padding-inline: 12px; }
        }
    </style>
</head>

<body>

    <main class="page-container">

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Data belum dapat disimpan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif


        <form action="{{ route('admin.alat.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-layout">

                {{-- KOLOM KIRI --}}
                <section class="panel">

                    <div class="panel-header">
                        <h5>Informasi Produk</h5>
                        <p>Masukkan detail dan spesifikasi peralatan.</p>
                    </div>

                    <div class="panel-body">

                        <div class="section-label">
                            Detail Peralatan
                        </div>

                        <div class="field-group">

                            <label for="nama_alat" class="form-label">
                                Nama Peralatan <span class="required">*</span>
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


                        <div class="field-group">

                            <label for="kategori" class="form-label">
                                Kategori <span class="required">*</span>
                            </label>

                            <select name="kategori" id="kategori" class="form-select" required>

                                <option value="">Pilih kategori peralatan</option>

                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori }}"
                                        @selected(old('kategori') == $kategori)>
                                        {{ $kategori }}
                                    </option>
                                @endforeach

                            </select>

                        </div>


                        <div class="field-group">

                            <label for="deskripsi" class="form-label">
                                Deskripsi Peralatan
                            </label>

                            <textarea
                                name="deskripsi"
                                id="deskripsi"
                                class="form-control"
                                rows="4"
                                placeholder="Jelaskan fungsi, kondisi, dan informasi peralatan..."
                            >{{ old('deskripsi') }}</textarea>

                            <div class="field-hint">
                                Gunakan deskripsi yang jelas dan informatif.
                            </div>

                        </div>


                        <hr class="field-divider">


                        <div class="section-label">
                            Informasi Penyewaan
                        </div>


                        <div class="row g-3">

                            <div class="col-md-6">

                                <div class="field-group">

                                    <label for="harga_sewa" class="form-label">
                                        Harga Sewa / Hari <span class="required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="harga_sewa"
                                        id="harga_sewa"
                                        class="form-control"
                                        min="0"
                                        step="0.01"
                                        placeholder="35000"
                                        value="{{ old('harga_sewa') }}"
                                        required
                                    >

                                    <div class="field-hint">
                                        Dalam satuan Rupiah.
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="field-group">

                                    <label for="stok" class="form-label">
                                        Stok Tersedia <span class="required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="stok"
                                        id="stok"
                                        class="form-control"
                                        min="0"
                                        placeholder="5"
                                        value="{{ old('stok', 0) }}"
                                        required
                                    >

                                    <div class="field-hint">
                                        Jumlah unit peralatan.
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- KOLOM KANAN --}}
                <aside class="panel image-panel">

                    <div class="panel-header">
                        <h5>Foto Peralatan</h5>
                        <p>Tambahkan foto produk untuk katalog.</p>
                    </div>

                    <div class="panel-body">

                        <label for="gambar" class="form-label">
                            Gambar Produk
                        </label>

                        <label for="gambar" class="image-upload" id="upload-area">

                            <div class="image-upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>

                            <h6>Pilih foto peralatan</h6>

                            <p>
                                Klik untuk memilih gambar<br>
                                JPG, JPEG, PNG, WEBP
                            </p>

                        </label>

                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            class="d-none"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <img
                            id="preview-gambar"
                            class="image-preview d-none"
                            src=""
                            alt="Preview gambar peralatan"
                        >

                        <div class="image-note">
                            <i class="bi bi-info-circle"></i>
                            Gunakan gambar produk yang jelas dengan latar belakang rapi. Ukuran maksimal 2 MB.
                        </div>

                    </div>

                </aside>

            </div>


            {{-- ACTION --}}
            <div class="form-actions">

                <div class="action-note">
                    <i class="bi bi-shield-check me-1"></i>
                    Pastikan seluruh informasi sudah sesuai.
                </div>

                <div class="action-buttons">

                    <a href="{{ route('admin.alat.index') }}" class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check2 me-1"></i>
                        Simpan Peralatan
                    </button>

                </div>

            </div>

        </form>

    </main>


    <script>
        const inputGambar = document.getElementById('gambar');
        const previewGambar = document.getElementById('preview-gambar');
        const uploadArea = document.getElementById('upload-area');

        inputGambar.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                previewGambar.src = '';
                previewGambar.classList.add('d-none');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, PNG, atau WEBP.');
                this.value = '';
                previewGambar.classList.add('d-none');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                this.value = '';
                previewGambar.classList.add('d-none');
                return;
            }

            previewGambar.src = URL.createObjectURL(file);
            previewGambar.classList.remove('d-none');

        });


        // Drag and drop gambar
        uploadArea.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', function () {
            this.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('dragover');

            const files = e.dataTransfer.files;

            if (files.length > 0) {
                inputGambar.files = files;
                inputGambar.dispatchEvent(new Event('change'));
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>