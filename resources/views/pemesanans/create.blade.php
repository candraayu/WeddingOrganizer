<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemesanan - Wedding Organizer</title>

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
            font-weight: 600;
            color: #b84c75;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Tambah Pemesanan</h1>

        <div class="card card-custom">
            <div class="card-body">

                {{-- Error Validation --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong><br>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('pemesanans.store') }}" method="POST">
                    @csrf

                    {{-- Kode Pemesanan --}}
                    <div class="mb-3">
                        <label>Kode Pemesanan</label>
                        <input type="text" value="{{ $kodePemesanan }}" class="form-control rounded-pill" disabled>
                    </div>


                    {{-- Klien --}}
                    <div class="mb-3">
                        <label>Pilih Klien</label>
                        <select name="klien_id" class="form-select rounded-pill" required>
                            <option value="">-- Pilih Klien --</option>
                            @foreach ($kliens as $k)
                            <option value="{{ $k->id }}" {{ old('klien_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->namaPengantinPria }} & {{ $k->namaPengantinWanita }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Paket WO --}}
                    <div class="mb-3">
                        <label>Pilih Paket WO</label>
                        <select name="paketwo_id" class="form-select rounded-pill" required>
                            <option value="">-- Pilih Paket --</option>
                            @foreach ($paketwo as $p)
                            <option value="{{ $p->id }}" {{ old('paketwo_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->namaPaket }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal Acara --}}
                    <div class="mb-3">
                        <label>Tanggal Acara</label>
                        <input type="date" name="tanggalAcara"
                            value="{{ old('tanggalAcara') }}"
                            class="form-control rounded-pill" required>
                    </div>

                    {{-- Lokasi Acara --}}
                    <div class="mb-3">
                        <label>Lokasi Acara</label>
                        <input type="text" name="lokasiAcara"
                            value="{{ old('lokasiAcara') }}"
                            class="form-control rounded-pill" required>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label>Status Pemesanan</label>
                        <select name="status" class="form-select rounded-pill" required>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="canceled" {{ old('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                            <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>

                    {{-- Submit --}}
                    <div class="text-end mt-4">
                        <a href="{{ route('pemesanans.index') }}" class="btn btn-secondary rounded-pill px-4">
                            Kembali
                        </a>

                        <button class="btn btn-save text-white rounded-pill px-4">
                            Simpan Pemesanan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>