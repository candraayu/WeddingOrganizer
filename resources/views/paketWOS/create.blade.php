<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket WO - Wedding Organizer</title>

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
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Tambah Paket WO</h1>

            <a href="{{ route('paketwos.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 shadow-sm">
                Kembali
            </a>
        </div>

        <div class="card card-custom">
            <div class="card-body">

                <form action="{{ route('paketwos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama Paket --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Paket</label>
                        <input type="text" name="namaPaket" value="{{ old('namaPaket') }}"
                            class="form-control" required>
                        @error('namaPaket')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="number" name="harga" value="{{ old('harga') }}"
                            class="form-control" required>
                        @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Paket</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
                        Simpan Paket
                    </button>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>