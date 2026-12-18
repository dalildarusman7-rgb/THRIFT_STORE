<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kasir - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Kasir THRIFT STORE</h2>
        <p class="text-muted">Input transaksi penjualan pakaian bekas</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Transaksi belum dapat disimpan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($products->isEmpty())
        <div class="alert alert-warning">
            Belum ada produk dengan stok tersedia. Tambahkan produk atau stok terlebih dahulu.
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                Informasi Transaksi
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Pelanggan</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Pelanggan Umum</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Penjualan</label>
                        <input type="date"
                               name="sale_date"
                               class="form-control"
                               value="{{ old('sale_date', date('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Daftar Barang</strong>

                <button type="button" class="btn btn-sm btn-primary" id="addProduct">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:250px">Produk</th>
                                <th>Harga</th>
                                <th style="width:120px">Jumlah</th>
                                <th>Subtotal</th>
                                <th style="width:80px">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="productRows"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                Pembayaran
            </div>

            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="col-md-5">

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total Belanja</strong>
                            <strong id="totalText">Rp 0</strong>
                        </div>

                        <input type="hidden" id="totalValue" value="0">

                        <div class="mb-3">
                            <label class="form-label">Uang Dibayarkan</label>
                            <input type="number"
                                   name="paid_amount"
                                   id="paidAmount"
                                   class="form-control form-control-lg"
                                   min="0"
                                   step="1"
                                   value="{{ old('paid_amount', 0) }}"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <strong>Kembalian</strong>
                            <strong class="text-success" id="changeText">Rp 0</strong>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-5">
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            <button type="submit"
                    class="btn btn-success btn-lg"
                    id="saveButton"
                    {{ $products->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-check-circle"></i> Simpan Transaksi
            </button>
        </div>

    </form>
</div>

@php
    $productsForJs = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'price' => (float) $product->selling_price,
            'stock' => (int) $product->stock,
        ];
    })->values();
@endphp

<script>
    // Data produk dari Laravel
    const products = @json($productsForJs);

    // Mengambil elemen HTML
    const rows = document.getElementById('productRows');
    const addButton = document.getElementById('addProduct');
    const paidInput = document.getElementById('paidAmount');
    const saleForm = document.getElementById('saleForm');

    let rowIndex = 0;

    // Format Rupiah
    function rupiah(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }

    // Menambahkan baris produk
    function addRow() {
        const index = rowIndex++;

        const tr = document.createElement('tr');

        let options = '<option value="">-- Pilih Produk --</option>';

        products.forEach(product => {
            options += `
                <option value="${product.id}">
                    ${product.code} - ${product.name}
                    (Stok: ${product.stock})
                </option>
            `;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${index}][product_id]"
                        class="form-select product-select"
                        required>
                    ${options}
                </select>
            </td>

            <td class="price-text">Rp 0</td>

            <td>
                <input type="number"
                       name="items[${index}][quantity]"
                       class="form-control quantity-input"
                       min="1"
                       max="999999"
                       value="1"
                       required>
            </td>

            <td class="subtotal-text">Rp 0</td>

            <td>
                <button type="button"
                        class="btn btn-danger btn-sm remove-row">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        rows.appendChild(tr);

        tr.querySelector('.product-select')
            .addEventListener('change', calculate);

        tr.querySelector('.quantity-input')
            .addEventListener('input', calculate);

        tr.querySelector('.remove-row')
            .addEventListener('click', function () {
                tr.remove();
                calculate();
            });

        calculate();
    }

    // Menghitung total transaksi
    function calculate() {
        let total = 0;

        rows.querySelectorAll('tr').forEach(tr => {
            const selectedId = tr.querySelector('.product-select').value;
            const quantityInput = tr.querySelector('.quantity-input');

            const product = products.find(
                p => String(p.id) === String(selectedId)
            );

            const price = product ? product.price : 0;

            let quantity = Math.max(
                0,
                Number(quantityInput.value) || 0
            );

            if (product && quantity > product.stock) {
                quantity = product.stock;
                quantityInput.value = product.stock;
            }

            const subtotal = price * quantity;

            tr.querySelector('.price-text').textContent = rupiah(price);
            tr.querySelector('.subtotal-text').textContent = rupiah(subtotal);

            total += subtotal;
        });

        document.getElementById('totalText').textContent = rupiah(total);
        document.getElementById('totalValue').value = total;

        const paid = Number(paidInput.value) || 0;
        const change = Math.max(0, paid - total);

        document.getElementById('changeText').textContent = rupiah(change);
    }

    // Tombol tambah produk
    addButton.addEventListener('click', function () {
        addRow();
    });

    // Perubahan pembayaran
    paidInput.addEventListener('input', calculate);

    // Baris pertama otomatis tersedia
    if (products.length > 0) {
        addRow();
    }

    // Validasi sebelum menyimpan
    saleForm.addEventListener('submit', function (event) {
        const productRows = rows.querySelectorAll('tr');

        if (productRows.length === 0) {
            event.preventDefault();
            alert('Tambahkan minimal satu produk.');
            return;
        }

        const total = Number(document.getElementById('totalValue').value);
        const paid = Number(paidInput.value);

        if (total <= 0) {
            event.preventDefault();
            alert('Pilih produk terlebih dahulu.');
            return;
        }

        if (paid < total) {
            event.preventDefault();
            alert('Uang pembayaran belum mencukupi.');
            return;
        }
    });
</script>

</body>
</html>
