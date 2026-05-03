<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Klien - {{ $klien->kodeKlien }}</title>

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

        table th {
            background: #ffe0eb !important;
            color: #b85b7c;
            width: 30%;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5 mb-5">

        <h1 class="fw-bold title mb-4">Detail Klien</h1>

        <div class="card card-custom mb-4">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <tbody>
                            <tr>
                                <th>Kode Klien</th>
                                <td><span class="badge bg-light text-dark">{{ $klien->kodeKlien }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Pengantin Pria</th>
                                <td>{{ $klien->namaPengantinPria }}</td>
                            </tr>
                            <tr>
                                <th>Nama Pengantin Wanita</th>
                                <td>{{ $klien->namaPengantinWanita }}</td>
                            </tr>
                            <tr>
                                <th>No HP</th>
                                <td>{{ $klien->noHp }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $klien->email }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $klien->alamat }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('kliens.index') }}" class="btn btn-secondary rounded-pill px-4">
                Kembali
            </a>

            <a href="{{ route('kliens.edit', $klien) }}" class="btn btn-warning rounded-pill px-4">
                Edit Klien
            </a>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>