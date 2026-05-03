<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan - Wedding Organizer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .btn-pink {
            background: #d26a98;
            color: white;
        }

        .btn-pink:hover {
            background: #b85782;
        }

        .badge-rose {
            background-color: #f8ddef;
            color: #b84c75;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Edit Pemesanan</h1>

        <div class="card card-custom">
            <div class="card-body">

                {{-- tampilkan error validasi --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('pemesanans.update', $pemesanan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kode Pemesanan (readonly + hidden) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Pemesanan</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $pemesanan->kodePemesanan }}"
                            readonly>

                        {{-- penting agar terkirim ke controller --}}
                        <input type="hidden"
                            name="kodePemesanan"
                            value="{{ $pemesanan->kodePemesanan }}">
                    </div>

                    {{-- Klien --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Klien</label>
                        <select name="klien_id" class="form-control" required>
                            <option value="">-- Pilih Klien --</option>

                            @foreach ($kliens as $klien)
                            <option value="{{ $klien->id }}"
                                {{ $pemesanan->klien_id == $klien->id ? 'selected' : '' }}>
                                {{ $klien->namaPengantinPria }} & {{ $klien->namaPengantinWanita }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Paket WO --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Paket WO</label>
                        <select name="paketwo_id" class="form-control" required>
                            <option value="">-- Pilih Paket --</option>

                            @foreach ($paketwo as $paket)
                            <option value="{{ $paket->id }}"
                                {{ $pemesanan->paketwo_id == $paket->id ? 'selected' : '' }}>
                                {{ $paket->namaPaket }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal Acara --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Acara</label>
                        <input type="date"
                            name="tanggalAcara"
                            class="form-control"
                            value="{{ $pemesanan->tanggalAcara }}"
                            required>
                    </div>

                    {{-- Lokasi Acara --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi Acara</label>
                        <input type="text"
                            name="lokasiAcara"
                            class="form-control"
                            value="{{ $pemesanan->lokasiAcara }}"
                            required>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" {{ $pemesanan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $pemesanan->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="canceled" {{ $pemesanan->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                            <option value="done" {{ $pemesanan->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('pemesanans.index') }}"
                            class="btn btn-secondary rounded-pill px-4">
                            Kembali
                        </a>

                        <button type="submit"
                            class="btn btn-pink rounded-pill px-5">
                            Simpan Perubahan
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