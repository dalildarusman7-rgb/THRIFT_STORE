<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laporan Penjualan - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="fw-bold">Laporan Penjualan</h2>
        <p class="text-muted">
            Laporan transaksi penjualan THRIFT STORE
        </p>
    </div>


    <!-- FILTER TANGGAL -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-calendar-range"></i>
                Filter Periode Penjualan
            </h5>

            <form action="{{ route('reports.sales') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">

                        <label class="form-label">
                            Tanggal Awal
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}"
                        >

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}"
                        >

                    </div>

                    <div class="col-md-4 d-flex gap-2">

                        <button type="submit" class="btn btn-primary">

                            <i class="bi bi-search"></i>
                            Cari

                        </button>

                        <a href="{{ route('reports.sales') }}"
                           class="btn btn-secondary">

                            Reset

                        </a>

                    </div>

                </div>

            </form>


            <hr>


            <!-- FILTER CEPAT -->
            <div class="mb-3">

                <h6 class="fw-bold mb-2">
                    Filter Cepat
                </h6>

                <div class="d-flex gap-2 flex-wrap">

                    <!-- HARI INI -->
                    <a href="{{ route('reports.sales', [
                        'start_date' => now()->toDateString(),
                        'end_date' => now()->toDateString()
                    ]) }}"
                       class="btn btn-outline-success btn-sm">

                        <i class="bi bi-calendar-day"></i>
                        Hari Ini

                    </a>


                    <!-- BULAN INI -->
                    <a href="{{ route('reports.sales', [
                        'start_date' => now()->startOfMonth()->toDateString(),
                        'end_date' => now()->endOfMonth()->toDateString()
                    ]) }}"
                       class="btn btn-outline-primary btn-sm">

                        <i class="bi bi-calendar-month"></i>
                        Bulan Ini

                    </a>

                </div>

            </div>


            <hr>


            <!-- EXPORT EXCEL DAN PDF -->
            <div>

                <h6 class="fw-bold mb-2">
                    Export Laporan
                </h6>

                <div class="d-flex gap-2 flex-wrap">

                    <!-- EXPORT EXCEL -->
                    <a href="{{ route('sales.export', request()->only('start_date', 'end_date')) }}"
                       class="btn btn-success">

                        <i class="bi bi-file-earmark-excel"></i>
                        Export Excel

                    </a>


                    <!-- EXPORT PDF -->
                    <a href="{{ route('sales.export.pdf', request()->only('start_date', 'end_date')) }}"
                       class="btn btn-danger">

                        <i class="bi bi-file-earmark-pdf"></i>
                        Export PDF

                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- RINGKASAN LAPORAN -->
    <div class="row g-3 mb-4">


        <!-- TOTAL OMZET -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Total Omzet Penjualan
                    </p>

                    <h4 class="fw-bold text-success">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h4>

                    <i class="bi bi-cash-stack text-success fs-3"></i>

                </div>

            </div>

        </div>


        <!-- JUMLAH TRANSAKSI -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Jumlah Transaksi
                    </p>

                    <h4 class="fw-bold text-primary">
                        {{ $transactionCount }}
                    </h4>

                    <i class="bi bi-receipt text-primary fs-3"></i>

                </div>

            </div>

        </div>


        <!-- JUMLAH PRODUK TERJUAL -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Jumlah Pakaian Terjual
                    </p>

                    <h4 class="fw-bold text-warning">
                        {{ $totalItems }}
                    </h4>

                    <i class="bi bi-bag-check text-warning fs-3"></i>

                </div>

            </div>

        </div>

    </div>


    <!-- 5 PRODUK TERLARIS -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-trophy text-warning"></i>
                5 Produk Terlaris

            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($topProducts as $product)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $product['name'] }}
                                </td>

                                <td>
                                    {{ $product['quantity'] }}
                                </td>

                                <td>
                                    Rp {{ number_format($product['revenue'], 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-3">
                                    Belum ada data produk terjual.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- RINCIAN TRANSAKSI -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <h5 class="fw-bold mb-0">
                    Rincian Transaksi Penjualan
                </h5>

                <span class="badge bg-primary">
                    {{ $transactionCount }} Transaksi
                </span>

            </div>


            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nomor Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total Penjualan</th>
                            <th>Metode Pembayaran</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($sales as $sale)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $sale->invoice_number }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $sale->customer->name ?? 'Pelanggan Umum' }}
                                </td>

                                <td>
                                    Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $sale->payment_method }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-4">

                                    Belum ada transaksi pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- KEMBALI KE DASHBOARD -->
    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary mt-4">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
