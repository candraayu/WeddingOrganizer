<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Vendor</title>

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
            border: none;
            color: white;
        }

        .btn-pink:hover {
            background: #b85782;
        }

        .card-custom {
            border-radius: 18px;
            padding: 25px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        label {
            color: #b84c75;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 15px;
            border-color: #d26a98;
        }
    </style>
</head>

@include('partials.navbar')

<body>

    <div class="container mt-5">

        <h2 class="fw-bold title mb-4">Tambah Vendor Baru</h2>

        <div class="card card-custom">

            <form action="{{ route('vendors.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">

                    <!-- Nama Vendor -->
                    <div class="col-md-6">
                        <label>Nama Vendor</label>
                        <input type="text" name="namaVendor" class="form-control" required>
                    </div>

                    <!-- Kategori Vendor -->
                    <div class="col-md-6">
                        <label>Kategori Vendor</label>
                        <select name="kategoriVendor" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makeup">Makeup</option>
                            <option value="Dekor">Dekor</option>
                            <option value="Catering">Catering</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                        </select>
                    </div>

                    <!-- Kontak -->
                    <div class="col-md-6">
                        <label>Kontak Vendor</label>
                        <input type="text" name="kontak" class="form-control" placeholder="0812xxxx" required>
                    </div>

                    <!-- Alamat -->
                    <div class="col-md-6">
                        <label>Alamat Vendor</label>
                        <input type="text" name="alamat" class="form-control" required>
                    </div>

                    <!-- Gambar -->
                    <div class="col-md-12">
                        <label>Upload Gambar Vendor</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('vendors.index') }}" class="btn btn-secondary rounded-pill px-4">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-pink rounded-pill px-4">
                        Simpan Vendor
                    </button>
                </div>

            </form>

        </div>

    </div>


    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>