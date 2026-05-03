<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemesanan Vendor</title>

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
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Tambah Pemesanan Vendor</h1>

        <div class="card card-custom">
            <div class="card-body">

                {{-- Tampilkan error --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('pemesananVendors.store') }}" method="POST">
                    @csrf

                    {{-- Kode Otomatis --}}
                    <div class="mb-3">
                        <label class="form-label">Kode Pemesanan Vendor</label>
                        <input type="text" name="kodePemesananVendor"
                            class="form-control" value="{{ $kodePemesananVendor }}" readonly>
                    </div>

                    {{-- Pemesanan --}}
                    <div class="mb-3">
                        <label class="form-label">Pemesanan</label>
                        <select name="pemesanan_id" class="form-control" required>
                            <option value="">-- Pilih Pemesanan --</option>
                            @foreach ($pemesanans as $p)
                            <option value="{{ $p->id }}">{{ $p->kodePemesanan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Vendor --}}
                    <div class="mb-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor_id" class="form-control" required>
                            <option value="">-- Pilih Vendor --</option>
                            @foreach ($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->namaVendor }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3"></textarea>
                    </div>

                    <button class="btn btn-save text-white px-4 py-2 rounded-pill">
                        Simpan
                    </button>

                    <a href="{{ route('pemesananVendors.index') }}"
                        class="btn btn-secondary px-4 rounded-pill">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>