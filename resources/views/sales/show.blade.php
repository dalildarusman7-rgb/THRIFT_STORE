<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Penjualan - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width:850px">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold">THRIFT STORE</h2>
                <p class="text-muted mb-0">Bukti Transaksi Penjualan</p>
                <hr>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1"><strong>No. Invoice:</strong></p>
                    <p>{{ $sale->invoice_number }}</p>

                    <p class="mb-1"><strong>Pelanggan:</strong></p>
                    <p>{{ $sale->customer->name ?? 'Pelanggan Umum' }}</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><strong>Tanggal:</strong></p>
                    <p>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}</p>

                    <p class="mb-1"><strong>Metode Pembayaran:</strong></p>
                    <p>{{ $sale->payment_method }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sale->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>Total Belanja</th>
                            <td class="text-end">
                                Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Uang Dibayarkan</th>
                            <td class="text-end">
                                Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Kembalian</th>
                            <td class="text-end fw-bold text-success">
                                Rp {{ number_format($sale->change_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="mb-1">Terima kasih telah berbelanja!</p>
                <small class="text-muted">Simpan struk ini sebagai bukti transaksi.</small>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-between mt-3 no-print">
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            Cetak Struk
        </button>
    </div>

</div>

</body>
</html>
