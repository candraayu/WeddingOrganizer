<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Klien - Wedding Organizer</title>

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
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold title">Daftar Klien</h1>

        <a href="{{ route('kliens.create') }}" class="btn btn-add text-white rounded-pill px-4 py-2 shadow-sm">
            + Tambah Klien
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Klien</th>
                            <th>Pengantin Pria</th>
                            <th>Pengantin Wanita</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kliens as $klien)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge badge-rose px-3">{{ $klien->kodeKlien}}</span></td>
                            <td>{{ $klien->namaPengantinPria}}</td>
                            <td>{{ $klien->namaPengantinWanita}}</td>
                            <td>{{ $klien->noHp }}</td>
                            <td>{{ $klien->email }}</td>
                            <td>{{ $klien->alamat }}</td>

                            <td>
                                <a href="{{ route('kliens.show', $klien) }}" 
                                   class="btn btn-sm btn-outline-info rounded-pill mb-1">
                                    View
                                </a>

                                <a href="{{ route('kliens.edit', $klien) }}" 
                                   class="btn btn-sm btn-outline-warning rounded-pill mb-1">
                                    Edit
                                </a>

                                <form action="{{ route('kliens.destroy', $klien) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Hapus klien ini?')">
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
                            <td colspan="8" class="text-muted py-3">Belum ada data klien.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kliens->links() }}
            </div>

        </div>
    </div>

</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
