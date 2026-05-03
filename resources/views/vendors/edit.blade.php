<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vendor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .btn-pink {
            background: #d26a98;
            color: white;
            border: none;
            border-radius: 10px;
        }

        .btn-pink:hover {
            background: #b85782;
            color: white;
        }

        .border-pink {
            border: 2px solid #d26a98 !important;
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Edit Vendor</h1>

        <div class="card p-4 shadow-sm" style="border-radius:15px; border-left:5px solid #d26a98;">

            <form action="{{ route('vendors.update', $vendor->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Upload Gambar --}}
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Gambar Vendor</label>
                        <input type="file" name="gambar" class="form-control border-pink rounded-pill">

                        @if ($vendor->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $vendor->gambar) }}"
                                width="150"
                                class="rounded shadow">
                        </div>
                        @endif
                    </div>

                    {{-- Kode Vendor (Readonly) --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kode Vendor</label>
                        <input type="text"
                            class="form-control border-pink rounded-pill bg-light"
                            value="{{ $vendor->kodeVendor }}"
                            readonly>

                        {{-- IMPORTANT: hidden agar tetap ke server --}}
                        <input type="hidden" name="kodeVendor" value="{{ $vendor->kodeVendor }}">
                    </div>

                    {{-- Nama Vendor --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Vendor</label>
                        <input type="text" name="namaVendor"
                            class="form-control border-pink rounded-pill"
                            value="{{ old('namaVendor', $vendor->namaVendor) }}" required>
                    </div>

                    {{-- Kategori Vendor --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kategori Vendor</label>
                        <select name="kategoriVendor" class="form-select border-pink rounded-pill" required>
                            <option value="Makeup" {{ $vendor->kategoriVendor=='Makeup'?'selected':'' }}>Makeup</option>
                            <option value="Dekor" {{ $vendor->kategoriVendor=='Dekor'?'selected':'' }}>Dekor</option>
                            <option value="Catering" {{ $vendor->kategoriVendor=='Catering'?'selected':'' }}>Catering</option>
                            <option value="Dokumentasi" {{ $vendor->kategoriVendor=='Dokumentasi'?'selected':'' }}>Dokumentasi</option>
                        </select>
                    </div>

                    {{-- Kontak --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kontak</label>
                        <input type="text" name="kontak"
                            class="form-control border-pink rounded-pill"
                            value="{{ old('kontak', $vendor->kontak) }}" required>
                    </div>

                    {{-- Alamat --}}
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Alamat</label>
                        <textarea name="alamat"
                            class="form-control border-pink rounded"
                            rows="3" required>{{ old('alamat', $vendor->alamat) }}</textarea>
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('vendors.index') }}" class="btn btn-secondary rounded-pill px-4">
                        Kembali
                    </a>

                    <button class="btn btn-pink rounded-pill px-4">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>

    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>