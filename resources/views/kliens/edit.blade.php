<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Klien - {{ $klien->kodeKlien }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .btn-save {
            background: #d26a98;
            border: none;
        }

        .btn-save:hover {
            background: #b85782;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        label {
            color: #b84c75;
            font-weight: 600;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Edit Data Klien</h1>

        <div class="card card-custom">
            <div class="card-body">

                <form action="{{ route('kliens.update', $klien) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kode Klien (readonly) --}}
                    <div class="mb-3">
                        <label class="form-label">Kode Klien</label>
                        <input type="text" class="form-control rounded-pill"
                            value="{{ $klien->kodeKlien }}" readonly>
                    </div>

                    {{-- Nama Pengantin Pria --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Pengantin Pria</label>
                        <input type="text" name="namaPengantinPria"
                            value="{{ old('namaPengantinPria', $klien->namaPengantinPria) }}"
                            class="form-control rounded-pill" required>
                        @error('namaPengantinPria')
                        <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Pengantin Wanita --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Pengantin Wanita</label>
                        <input type="text" name="namaPengantinWanita"
                            value="{{ old('namaPengantinWanita', $klien->namaPengantinWanita) }}"
                            class="form-control rounded-pill" required>
                        @error('namaPengantinWanita')
                        <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- No HP --}}
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="noHp"
                            value="{{ old('noHp', $klien->noHp) }}"
                            class="form-control rounded-pill" required>
                        @error('noHp')
                        <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $klien->email) }}"
                            class="form-control rounded-pill" required>
                        @error('email')
                        <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                            class="form-control" rows="3" required>{{ old('alamat', $klien->alamat) }}</textarea>
                        @error('alamat')
                        <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-save text-white rounded-pill px-4 me-2">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('kliens.index') }}"
                            class="btn btn-secondary rounded-pill px-4">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>