<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Stok - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Transaksi Stok</h4>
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

            <form action="{{ route('stock.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Produk</label>

                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->code }} - {{ $product->name }}
                                (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>

                    <select name="type" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="masuk" {{ old('type') == 'masuk' ? 'selected' : '' }}>
                            Stok Masuk
                        </option>
                        <option value="keluar" {{ old('type') == 'keluar' ? 'selected' : '' }}>
                            Stok Keluar
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number"
                           name="quantity"
                           class="form-control"
                           min="1"
                           value="{{ old('quantity') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="date"
                           name="movement_date"
                           class="form-control"
                           value="{{ old('movement_date', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="note"
                              class="form-control"
                              rows="3">{{ old('note') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('stock.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Transaksi
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
