<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Pemesanan Vendor</title>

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

        .label {
            font-weight: 600;
            color: #b85b7c;
        }

        .badge-rose {
            background-color: #f8ddef;
            color: #b84c75;
            font-size: 0.9rem;
        }

        .btn-back {
            background: #d26a98;
            border: none;
        }

        .btn-back:hover {
            background: #b85782;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Detail Pemesanan Vendor</h1>

        <div class="card card-custom">
            <div class="card-body px-4 py-4">

                {{-- Kode --}}
                <div class="mb-3">
                    <div class="label mb-1">Kode Pemesanan Vendor</div>
                    <span class="badge badge-rose px-3 py-2">
                        {{ $pemesananVendor->kodePemesananVendor }}
                    </span>
                </div>

                {{-- Pemesanan --}}
                <div class="mb-3">
                    <div class="label mb-1">Kode Pemesanan</div>
                    <div>
                        {{ $pemesananVendor->pemesanan->kodePemesanan ?? '-' }}
                    </div>
                </div>

                {{-- Vendor --}}
                <div class="mb-3">
                    <div class="label mb-1">Vendor</div>
                    <div>
                        {{ $pemesananVendor->vendor->namaVendor ?? '-' }}
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="mb-4">
                    <div class="label mb-1">Catatan</div>
                    <div>
                        {{ $pemesananVendor->catatan ?? '-' }}
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('pemesananVendors.index') }}"
                        class="btn btn-back text-white rounded-pill px-4">
                        Kembali
                    </a>

                    <a href="{{ route('pemesananVendors.edit', $pemesananVendor->id) }}"
                        class="btn btn-outline-warning rounded-pill px-4">
                        Edit
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>