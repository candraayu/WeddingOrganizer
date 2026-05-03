<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemesanan - Wedding Organizer</title>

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
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        table th {
            background: #ffe0eb !important;
            color: #b85b7c;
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

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold title">Daftar Pemesanan</h1>

            <a href="{{ route('pemesanans.create') }}" class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
                + Tambah Pemesanan
            </a>
        </div>

        {{-- Card --}}
        <div class="card card-custom">
            <div class="card-body">

                {{-- Success message --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pemesanan</th>
                                <th>Klien</th>
                                <th>Paket WO</th>
                                <th>Tanggal Acara</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pemesanans as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="badge badge-rose px-3">
                                        {{ $p->kodePemesanan }}
                                    </span>
                                </td>

                                <td>{{ $p->klien->namaPengantinPria ?? '-' }} & {{ $p->klien->namaPengantinWanita ?? '-' }}</td>

                                <td>{{ $p->paketwo->namaPaket ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($p->tanggalAcara)->format('d M Y') }}
                                </td>

                                <td>{{ $p->lokasiAcara }}</td>

                                <td>
                                    @if($p->status == 'pending')
                                    <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                                    @elseif($p->status == 'confirmed')
                                    <span class="badge bg-success rounded-pill">Confirmed</span>
                                    @elseif($p->status == 'canceled')
                                    <span class="badge bg-danger rounded-pill">Canceled</span>
                                    @else
                                    <span class="badge bg-info rounded-pill">Done</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('pemesanans.show', $p) }}"
                                        class="btn btn-sm btn-outline-info rounded-pill mb-1">
                                        View
                                    </a>

                                    <a href="{{ route('pemesanans.edit', $p) }}"
                                        class="btn btn-sm btn-outline-warning rounded-pill mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('pemesanans.destroy', $p) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus pemesanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger rounded-pill">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-muted py-3">Belum ada data pemesanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $pemesanans->links() }}
                </div>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>