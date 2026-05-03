<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan - Wedding Organizer</title>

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

        .badge-rose {
            background-color: #f8ddef;
            color: #b84c75;
        }

        .btn-pink {
            background: #d26a98;
            color: white;
        }

        .btn-pink:hover {
            background: #b85782;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Detail Pemesanan</h1>

        <div class="card card-custom">
            <div class="card-body">

                <div class="mb-4">
                    <h4 class="fw-bold">Informasi Pemesanan</h4>
                    <hr>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-semibold">Kode Pemesanan</div>
                    <div class="col-md-8">
                        <span class="badge badge-rose px-3 py-2">
                            {{ $pemesanan->kodePemesanan }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-semibold">Nama Klien</div>
                    <div class="col-md-8">
                        {{ $pemesanan->klien->namaPengantinPria ?? '-' }}
                        &
                        {{ $pemesanan->klien->namaPengantinWanita ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-semibold">Paket WO</div>
                    <div class="col-md-8">
                        {{ $pemesanan->paketwo->namaPaket ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-semibold">Tanggal Acara</div>
                    <div class="col-md-8">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggalAcara)->format('d M Y') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-semibold">Lokasi Acara</div>
                    <div class="col-md-8">
                        {{ $pemesanan->lokasiAcara }}
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 fw-semibold">Status</div>
                    <div class="col-md-8">
                        @if($pemesanan->status == 'pending')
                        <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                        @elseif($pemesanan->status == 'confirmed')
                        <span class="badge bg-success rounded-pill">Confirmed</span>
                        @elseif($pemesanan->status == 'canceled')
                        <span class="badge bg-danger rounded-pill">Canceled</span>
                        @else
                        <span class="badge bg-info rounded-pill">Done</span>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('pemesanans.index') }}" class="btn btn-secondary rounded-pill px-4">
                        Kembali
                    </a>

                    <div>
                        <a href="{{ route('pemesanans.edit', $pemesanan) }}"
                            class="btn btn-outline-warning rounded-pill px-4 me-2">
                            Edit
                        </a>

                        <form action="{{ route('pemesanans.destroy', $pemesanan) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Hapus pemesanan ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-outline-danger rounded-pill px-4">
                                Hapus
                            </button>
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