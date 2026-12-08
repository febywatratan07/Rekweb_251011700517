<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk via API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
    <h3>Tambah Produk Baru (POST ke API)</h3>

    <!-- BLOK PENANGKAP PESAN ERROR VALIDASI (DARI CLIENT) -->
    @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <strong>Terjadi kesalahan!</strong> Data tidak sesuai ketentuan:
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- BLOK PENANGKAP ERROR DARI API SERVER (422 DLL) -->
    @if(session('error'))
    <div class="alert alert-danger mt-3">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('client.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        <!-- PASTIKAN INPUT FILE INI ADA -->
        <div class="mb-3">
            <label>Gambar Produk</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Produk</button>
    </form>
</body>

</html>