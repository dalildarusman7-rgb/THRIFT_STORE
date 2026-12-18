<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk - THRIFT STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 850px;">
        <div class="card-header bg-warning">
            <h4>Edit Produk Pakaian</h4>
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

            <form action="{{ route('products.update', $product->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code', $product->code) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Merek</label>
                        <input type="text" name="brand" class="form-control"
                               value="{{ old('brand', $product->brand) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <select name="size" class="form-select">
                            <option value="">Pilih Ukuran</option>
                            @foreach(['S', 'M', 'L', 'XL', 'XXL', 'All Size'] as $size)
                                <option value="{{ $size }}"
                                    {{ old('size', $product->size) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi Pakaian</label>
                        <select name="condition" class="form-select" required>
                            @foreach(['Sangat Baik', 'Baik', 'Layak Pakai'] as $condition)
                                <option value="{{ $condition }}"
                                    {{ old('condition', $product->condition) == $condition ? 'selected' : '' }}>
                                    {{ $condition }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Beli (Rp)</label>
                        <input type="number" name="purchase_price" class="form-control"
                               min="0" value="{{ old('purchase_price', $product->purchase_price) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual (Rp)</label>
                        <input type="number" name="selling_price" class="form-control"
                               min="0" value="{{ old('selling_price', $product->selling_price) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" name="stock" class="form-control"
                               min="0" value="{{ old('stock', $product->stock) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Foto Produk Baru</label>
                        <input type="file" name="photo" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>
                </div>

                @if($product->photo)
                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label><br>
                        <img src="{{ asset('storage/'.$product->photo) }}"
                             width="130" alt="Foto produk">
                    </div>
                @endif

                <button type="submit" class="btn btn-warning">
                    Update Produk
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
