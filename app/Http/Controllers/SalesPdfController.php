<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesPdfController extends Controller
{
    public function export(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Sale::with('customer');

        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'sale_date',
                '>=',
                $validated['start_date']
            );
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'sale_date',
                '<=',
                $validated['end_date']
            );
        }

        $sales = $query
            ->orderBy('sale_date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.sales-pdf', [
            'sales' => $sales
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-penjualan-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
