<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Vendor - Wedding Organizer</title>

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

        .card-vendor {
            border: none;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.10);
            transition: 0.2s;
        }

        .card-vendor:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .border-pink {
            border: 2px solid #d26a98 !important;
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="container mt-5 mb-5">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Daftar Vendor</h1>

            <a href="{{ route('vendors.create') }}" class="btn btn-pink px-4 py-2 shadow-sm">
                + Tambah Vendor
            </a>
        </div>

        {{-- FILTER & SEARCH --}}
        <div class="card p-4 shadow-sm mb-4" style="border-radius:15px; border-left:5px solid #d26a98;">
            <form action="{{ route('vendors.index') }}" method="GET">
                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control border-pink rounded-pill"
                            placeholder="Cari nama vendor / kode..."
                            value="{{ request('search') }}">
                    </div>

                    {{-- FILTER KATEGORI --}}
                    <div class="col-md-3">
                        <select name="kategoriVendor" class="form-select border-pink rounded-pill">
                            <option value="">Semua Kategori</option>
                            <option value="Makeup" {{ request('kategoriVendor')=='Makeup' ? 'selected' : '' }}>Makeup</option>
                            <option value="Dekor" {{ request('kategoriVendor')=='Dekor' ? 'selected' : '' }}>Dekor</option>
                            <option value="Catering" {{ request('kategoriVendor')=='Catering' ? 'selected' : '' }}>Catering</option>
                            <option value="Dokumentasi" {{ request('kategoriVendor')=='Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-pink w-100 rounded-pill fw-bold">Filter</button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('vendors.index') }}" class="btn btn-secondary w-100 rounded-pill fw-bold">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- DAFTAR VENDOR (CARD VIEW) --}}
        <div class="row">

            @forelse ($vendors as $vendor)
            <div class="col-md-4 mb-4">

                <div class="card card-vendor">

                    {{-- GAMBAR --}}
                    @if ($vendor->gambar)
                    <img src="{{ asset('storage/' . $vendor->gambar) }}"
                        class="card-img-top"
                        style="height:230px; object-fit:cover; border-radius:15px 15px 0 0;">
                    @else
                    <div class="bg-light text-center py-5"
                        style="border-radius:15px 15px 0 0; color:#777;">
                        Tidak ada gambar
                    </div>
                    @endif

                    <div class="card-body">

                        <h5 class="fw-bold" style="color:#d26a98;">
                            {{ $vendor->namaVendor }}
                        </h5>

                        <p class="mb-1"><strong>Kode:</strong> {{ $vendor->kodeVendor }}</p>
                        <p class="mb-1"><strong>Kategori:</strong> {{ $vendor->kategoriVendor }}</p>
                        <p class="mb-1"><strong>Kontak:</strong> {{ $vendor->kontak }}</p>

                        <p class="text-muted small">{{ $vendor->alamat }}</p>

                        {{-- TOMBOL ACTION (Versi Card Paket WO) --}}
                        <div class="d-flex gap-2 mt-3">

                            <a href="{{ route('vendors.show', $vendor->id) }}"
                                class="btn btn-sm btn-outline-info rounded-pill w-100">
                                View
                            </a>

                            <a href="{{ route('vendors.edit', $vendor->id) }}"
                                class="btn btn-sm btn-outline-warning rounded-pill w-100">
                                Edit
                            </a>

                            <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus vendor ini?')"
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

            <div class="col-12 text-center text-muted mt-4">
                <h5>Belum ada data vendor</h5>
            </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $vendors->withQueryString()->links() }}
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>