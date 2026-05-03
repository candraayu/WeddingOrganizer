<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Klien - Wedding Organizer</title>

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
            <h1 class="fw-bold title">Tambah Klien</h1>

            <a href="{{ route('kliens.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 shadow-sm">
                Kembali
            </a>
        </div>

        <div class="card card-custom">
            <div class="card-body">

                <form action="{{ route('kliens.store') }}" method="POST">
                    @csrf

                    {{-- Nama Pengantin Pria --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pengantin Pria</label>
                        <input type="text" name="namaPengantinPria"
                            value="{{ old('namaPengantinPria') }}"
                            class="form-control" required>
                        @error('namaPengantinPria')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Nama Pengantin Wanita --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pengantin Wanita</label>
                        <input type="text" name="namaPengantinWanita"
                            value="{{ old('namaPengantinWanita') }}"
                            class="form-control" required>
                        @error('namaPengantinWanita')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- No HP --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No HP</label>
                        <input type="text" name="noHp"
                            value="{{ old('noHp') }}"
                            class="form-control" required>
                        @error('noHp')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="form-control" required>
                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
                        Simpan Klien
                    </button>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>