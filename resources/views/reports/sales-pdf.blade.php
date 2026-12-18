<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan THRIFT STORE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 20px;
        }

        .header p {
            margin: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #243447;
            color: white;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .number {
            text-align: right;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>THRIFT STORE</h2>
        <p>LAPORAN PENJUALAN</p>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Invoice</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Transaksi</th>
                <th>Total Penjualan</th>
                <th>Uang Dibayar</th>
                <th>Uang Kembalian</th>
                <th>Metode Pembayaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>{{ $sale->invoice_number }}</td>

                    <td>
                        {{ $sale->customer->name ?? 'Pelanggan Umum' }}
                    </td>

                    <td class="center">
                        {{ $sale->sale_date }}
                    </td>

                    <td class="number">
                        Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                    </td>

                    <td class="number">
                        Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                    </td>

                    <td class="number">
                        Rp {{ number_format($sale->change_amount, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $sale->payment_method }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">
                        Belum ada transaksi penjualan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada {{ date('d-m-Y H:i') }}</p>
        <br><br>
        <p>Admin THRIFT STORE</p>
    </div>

</body>
</html>
