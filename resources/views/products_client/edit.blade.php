<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk via API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Edit Produk (PUT ke API)</h3>
    
    <!-- Peringatan Error Umum dari Session atau Validasi -->
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TAMBAHKAN enctype="multipart/form-data" DI SINI -->
    <form action="{{ route('client.products.update', $product['id']) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product['name']) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product['description'] ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" value="{{ old('price', $product['price']) }}" class="form-control @error('price') is-invalid @enderror" required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product['stock']) }}" class="form-control @error('stock') is-invalid @enderror" required>
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- INPUT GAMBAR DAN PREVIEW GAMBAR LAMA -->
        <div class="mb-3">
            <label class="form-label">Ganti Gambar Produk (Opsional)</label>
            
            @if(!empty($product['image']) && $product['image'] != 'no-image.jpg')
                <div class="mb-2">
                    <img src="http://rekweb_251011700517.test/storage/{{ $product['image'] }}" alt="Gambar Produk" width="100" class="img-thumbnail d-block mb-1">
                    <small class="text-muted">Gambar saat ini</small>
                </div>
            @endif

            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">
            Update ke API
        </button>
        
        <a href="{{ route('client.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</body>
</html>