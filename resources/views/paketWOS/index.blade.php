<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Paket WO</title>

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
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .badge-rose {
            background-color: #f8ddef;
            color: #b84c75;
        }

        .price {
            color: #d26a98;
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Daftar Paket Wedding Organizer</h1>

            <a href="{{ route('paketwos.create') }}"
                class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
                + Tambah Paket
            </a>
        </div>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- GRID CARD -->
        <div class="row g-4">

            @forelse ($paketwos as $paketWO)
            <div class="col-md-4">
                <div class="card card-custom">

                    <!-- Gambar -->
                    <img src="{{ asset('storage/' . $paketWO->gambar) }}" class="card-img-top" alt="gambar paket">

                    <div class="card-body">

                        <h5 class="fw-bold mb-1">{{ $paketWO->namaPaket }}</h5>

                        <span class="badge badge-rose px-3 mb-2">
                            {{ $paketWO->kodePaket }}
                        </span>

                        <p class="price">Rp {{ number_format($paketWO->harga, 0, ',', '.') }}</p>

                        <p class="text-muted small" style="min-height: 60px;">
                            {{ Str::limit($paketWO->deskripsi, 80) }}
                        </p>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('paketwos.show', $paketWO) }}"
                                class="btn btn-sm btn-outline-info rounded-pill w-100">
                                View
                            </a>

                            <a href="{{ route('paketwos.edit', $paketWO) }}"
                                class="btn btn-sm btn-outline-warning rounded-pill w-100">
                                Edit
                            </a>

                            <form action="{{ route('paketwos.destroy', $paketWO) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus paket ini?')"
                                class="w-100">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill w-100">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            @empty

            <div class="text-center text-muted py-5">
                Belum ada paket WO.
            </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $paketwos->links() }}
        </div>

    </div>

    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>