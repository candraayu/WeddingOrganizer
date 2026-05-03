<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pemesanan Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #fff4f8; }
        .title { color: #d26a98; }
        .btn-add { background: #d26a98; border: none; }
        .btn-add:hover { background: #b85782; }
        .card-custom {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(0,0,0,.08);
        }
        table th {
            background: #ffe0eb !important;
            color: #b85b7c;
        }
        .badge-rose {
            background: #f8ddef;
            color: #b84c75;
        }
    </style>
</head>

@include('partials.navbar')

<body>
<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold title">Daftar Pemesanan Vendor</h1>
        <a href="{{ route('pemesananVendors.create') }}"
           class="btn btn-add text-white rounded-pill px-4 shadow">
            + Tambah Pemesanan Vendor
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Pemesanan</th>
                            <th>Vendor</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-rose px-3">
                                    {{ $item->kodePemesananVendor }}
                                </span>
                            </td>
                            <td>{{ $item->pemesanan->kodePemesanan ?? '-' }}</td>
                            <td>{{ $item->vendor->namaVendor ?? '-' }}</td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                            <td>
                                <a href="{{ route('pemesananVendors.show', $item->id) }}"
                                   class="btn btn-outline-info btn-sm rounded-pill mb-1">View</a>

                                <a href="{{ route('pemesananVendors.edit', $item->id) }}"
                                   class="btn btn-outline-warning btn-sm rounded-pill mb-1">Edit</a>

                                <form action="{{ route('pemesananVendors.destroy', $item->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus data ini?')"
                                            class="btn btn-outline-danger btn-sm rounded-pill">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-3">
                                Belum ada data pemesanan vendor.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $data->links() }}

        </div>
    </div>
</div>
</body>
</html>
