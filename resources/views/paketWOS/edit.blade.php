<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket WO - Wedding Organizer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .btn-add {
            background: #d26a98;
            border: none;
        }

        .btn-add:hover {
            background: #b85782;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .preview-img {
            width: 220px;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Edit Paket WO</h1>

            <a href="{{ route('paketwos.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 shadow-sm">
                Kembali
            </a>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">

                <form action="{{ route('paketwos.update', $paketWO) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Paket --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Paket</label>
                        <input type="text" name="namaPaket"
                            class="form-control"
                            value="{{ old('namaPaket', $paketWO->namaPaket) }}" required>
                        @error('namaPaket')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="number" name="harga"
                            class="form-control"
                            value="{{ old('harga', $paketWO->harga) }}" required>
                        @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $paketWO->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Gambar Saat Ini --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Saat Ini</label><br>
                        <img src="{{ asset('storage/' . $paketWO->gambar) }}" class="preview-img mb-2" alt="">
                    </div>

                    {{-- Upload Gambar Baru --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <small class="text-muted d-block mt-1">Abaikan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <button type="submit" class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
                        Perbarui Paket
                    </button>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>