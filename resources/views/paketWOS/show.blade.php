<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket WO</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4f8;
        }

        .title {
            color: #d26a98;
        }

        .card-custom {
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        /* CONTAINER GAMBAR */
        .image-wrapper {
            width: 100%;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        /* GAMBAR MENYESUAIKAN UKURAN ASLI */
        .img-side {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 15px;
        }

        .price {
            color: #d26a98;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .badge-rose {
            background-color: #f8ddef;
            color: #b84c75;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Detail Paket WO</h1>

            <a href="{{ route('paketwos.index') }}"
                class="btn btn-secondary rounded-pill px-4 py-2 shadow-sm">
                Kembali
            </a>
        </div>

        {{-- Card --}}
        <div class="card card-custom">
            <div class="row g-0">

                {{-- FOTO (KIRI) --}}
                <div class="col-md-5">
                    <div class="image-wrapper">
                        <img src="{{ asset('storage/' . $paketWO->gambar) }}"
                            class="img-side"
                            alt="Gambar Paket WO">
                    </div>
                </div>

                {{-- DETAIL (KANAN) --}}
                <div class="col-md-7">
                    <div class="card-body p-4">

                        <h2 class="fw-bold mb-2">{{ $paketWO->namaPaket }}</h2>

                        <span class="badge-rose d-inline-block mb-3">
                            {{ $paketWO->kodePaket }}
                        </span>

                        <p class="price mb-3">
                            Rp {{ number_format($paketWO->harga, 0, ',', '.') }}
                        </p>

                        <h5 class="fw-semibold">Deskripsi Paket</h5>
                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $paketWO->deskripsi }}
                        </p>

                        {{-- Buttons --}}
                        <div class="d-flex gap-3 mt-4">

                            <a href="{{ route('paketwos.edit', $paketWO) }}"
                                class="btn btn-warning rounded-pill px-4 py-2 w-100">
                                Edit Paket
                            </a>

                            <form action="{{ route('paketwos.destroy', $paketWO) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus paket ini?')"
                                class="w-100">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger rounded-pill px-4 py-2 w-100">
                                    Hapus Paket
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>