<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk - THRIFT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 850px;">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Produk Pakaian</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code') }}" placeholder="THR001" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Jaket Denim" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Merek</label>
                        <input type="text" name="brand" class="form-control"
                               value="{{ old('brand') }}" placeholder="Levi's">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <select name="size" class="form-select">
                            <option value="">Pilih Ukuran</option>
                            @foreach(['S', 'M', 'L', 'XL', 'XXL', 'All Size'] as $size)
                                <option value="{{ $size }}"
                                    {{ old('size') == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi Pakaian</label>
                        <select name="condition" class="form-select" required>
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik" selected>Baik</option>
                            <option value="Layak Pakai">Layak Pakai</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Beli (Rp)</label>
                        <input type="number" name="purchase_price" class="form-control"
                               min="0" value="{{ old('purchase_price', 0) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual (Rp)</label>
                        <input type="number" name="selling_price" class="form-control"
                               min="0" value="{{ old('selling_price', 0) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" name="stock" class="form-control"
                               min="0" value="{{ old('stock', 0) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Foto Produk</label>
                        <input type="file" name="photo" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
