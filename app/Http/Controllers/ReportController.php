<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Sale::with([
            'customer',
            'items.product'
        ]);

        // Filter tanggal awal
        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'sale_date',
                '>=',
                $validated['start_date']
            );
        }

        // Filter tanggal akhir
        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'sale_date',
                '<=',
                $validated['end_date']
            );
        }

        // Mengambil data transaksi
        $sales = $query
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->get();

        // Menghitung total omzet
        $totalRevenue = $sales->sum('total_amount');

        // Menghitung jumlah transaksi
        $transactionCount = $sales->count();

        // Menghitung jumlah pakaian terjual
        $totalItems = $sales->sum(function ($sale) {
            return $sale->items->sum('quantity');
        });

        // Menghitung 5 produk terlaris
        $topProducts = $sales
            ->flatMap(function ($sale) {
                return $sale->items;
            })
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'name' => optional($items->first()->product)->name
                        ?? 'Produk tidak tersedia',

                    'quantity' => $items->sum('quantity'),

                    'revenue' => $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity')
            ->take(5);

        return view('reports.sales', compact(
            'sales',
            'totalRevenue',
            'transactionCount',
            'totalItems',
            'topProducts',
            'validated'
        ));
    }
}
