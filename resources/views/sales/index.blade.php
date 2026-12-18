<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Penjualan - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h2 class="fw-bold">Transaksi Penjualan</h2>
            <p class="text-muted mb-0">
                Daftar seluruh transaksi THRIFT STORE
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <!-- Tombol Export Excel -->
            <a href="{{ route('sales.export') }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i>
                Export Excel
            </a>

            <a href="{{ route('sales.export.pdf') }}" class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i>
    Export PDF
</a>

            <!-- Tombol Transaksi Baru -->
            <a href="{{ route('sales.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Transaksi Baru
            </a>

        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Metode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sales as $sale)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $sale->invoice_number }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $sale->customer->name ?? 'Pelanggan Umum' }}
                            </td>

                            <td>
                                Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                            </td>

                            <td>{{ $sale->payment_method }}</td>

                            <td>
                                <span class="badge bg-success">Lunas</span>
                            </td>

                            <td>
                                <a href="{{ route('sales.show', $sale->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard
    </a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
