<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Stok - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Manajemen Stok</h2>
            <p class="text-muted">Riwayat stok masuk dan keluar produk</p>
        </div>

        <a href="{{ route('stock.create') }}" class="btn btn-primary">
            + Tambah Transaksi Stok
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movements as $movement)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($movement->movement_date)->format('d-m-Y') }}
                                </td>

                                <td>{{ $movement->product->code }}</td>

                                <td>{{ $movement->product->name }}</td>

                                <td>
                                    @if($movement->type == 'masuk')
                                        <span class="badge bg-success">Stok Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Stok Keluar</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $movement->type == 'masuk' ? '+' : '-' }}{{ $movement->quantity }}
                                </td>

                                <td>{{ $movement->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada riwayat stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
