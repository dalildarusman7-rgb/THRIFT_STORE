<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Sale::with('customer');

        if ($this->startDate) {
            $query->whereDate('sale_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('sale_date', '<=', $this->endDate);
        }

        return $query
            ->orderBy('sale_date', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Invoice',
            'Nama Pelanggan',
            'Tanggal Transaksi',
            'Total Penjualan',
            'Uang Dibayar',
            'Uang Kembalian',
            'Metode Pembayaran',
        ];
    }

    public function map($sale): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $sale->invoice_number,
            $sale->customer->name ?? 'Pelanggan Umum',
            $sale->sale_date,
            $sale->total_amount,
            $sale->paid_amount,
            $sale->change_amount,
            $sale->payment_method,
        ];
    }
}
