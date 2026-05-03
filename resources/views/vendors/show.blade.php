<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Vendor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .card-custom {
            border-radius: 18px;
            background: #ffffff;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        .btn-pink {
            background: #d26a98;
            border: none;
            color: white;
            border-radius: 10px;
        }

        .btn-pink:hover {
            background: #b85782;
        }

        .label-text {
            font-weight: bold;
            color: #b84c75;
        }

        .vendor-img {
            border-radius: 15px;
            width: 100%;
            object-fit: cover;
            max-height: 350px;
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="container mt-5 mb-5">

        <h2 class="fw-bold title mb-4">Detail Vendor</h2>

        <div class="card card-custom">

            <div class="row">

                {{-- FOTO --}}
                <div class="col-md-5">
                    @if ($vendor->gambar)
                        <img src="{{ asset('storage/' . $vendor->gambar) }}" class="vendor-img">
                    @else
                        <div class="bg-light text-center py-5 rounded" style="height:350px;">
                            <small class="text-muted">Tidak ada gambar</small>
                        </div>
                    @endif
                </div>

                {{-- DETAIL --}}
                <div class="col-md-7">
                    <h3 class="fw-bold mt-3" style="color:#d26a98;">{{ $vendor->namaVendor }}</h3>

                    <p><span class="label-text">Kode Vendor:</span> {{ $vendor->kodeVendor }}</p>
                    <p><span class="label-text">Kategori:</span> {{ $vendor->kategoriVendor }}</p>
                    <p><span class="label-text">Kontak:</span> {{ $vendor->kontak }}</p>
                    <p><span class="label-text">Alamat:</span> {{ $vendor->alamat }}</p>

                    {{-- TOMBOL AKSI --}}
                    <div class="mt-4 d-flex gap-3">

                        <a href="{{ route('vendors.index') }}" class="btn btn-secondary rounded-pill px-4">
                            Kembali
                        </a>

                        <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-warning rounded-pill px-4">
                            Edit
                        </a>

                        <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger rounded-pill px-4">Hapus</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
