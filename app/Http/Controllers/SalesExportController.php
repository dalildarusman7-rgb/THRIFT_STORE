<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SalesExportController extends Controller
{
    public function export(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        return Excel::download(
            new SalesExport($startDate, $endDate),
            'laporan-penjualan-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
