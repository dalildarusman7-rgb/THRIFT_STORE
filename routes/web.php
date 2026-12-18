<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesExportController;
use App\Http\Controllers\SalesPdfController;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;


// ==========================================
// LOGIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);


// ==========================================
// HALAMAN ADMIN
// ==========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);


    // ======================================
    // DASHBOARD DINAMIS
    // ======================================

    Route::get('/dashboard', function () {

        // Total produk
        $totalProducts = Product::count();

        // Total seluruh stok
        $totalStock = Product::sum('stock');

        // Total pelanggan
        $totalCustomers = Customer::count();

        // Total penjualan
        $totalSales = Sale::sum('total_amount');

        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'totalCustomers' => $totalCustomers,
            'totalSales' => $totalSales,
        ]);

    })->name('dashboard');


    // ======================================
    // KATEGORI
    // ======================================

    Route::resource('categories', CategoryController::class);


    // ======================================
    // PRODUK
    // ======================================

    Route::resource('products', ProductController::class);


    // ======================================
    // PELANGGAN
    // ======================================

    Route::resource('customers', CustomerController::class);


    // ======================================
    // TRANSAKSI PENJUALAN
    // ======================================

    Route::get('/sales', [SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/create', [SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/sales', [SaleController::class, 'store'])
        ->name('sales.store');


    // ======================================
    // EXPORT EXCEL
    // ======================================

    Route::get('/sales/export', [SalesExportController::class, 'export'])
        ->name('sales.export');


    // ======================================
    // EXPORT PDF
    // ======================================

    Route::get('/sales/export-pdf', [SalesPdfController::class, 'export'])
        ->name('sales.export.pdf');


    // DETAIL PENJUALAN
    Route::get('/sales/{sale}', [SaleController::class, 'show'])
        ->name('sales.show');


    // ======================================
    // MANAJEMEN STOK
    // ======================================

    Route::get('/stock', [StockMovementController::class, 'index'])
        ->name('stock.index');

    Route::get('/stock/create', [StockMovementController::class, 'create'])
        ->name('stock.create');

    Route::post('/stock', [StockMovementController::class, 'store'])
        ->name('stock.store');


    // ======================================
    // LAPORAN PENJUALAN
    // ======================================

    Route::get('/reports/sales', [ReportController::class, 'sales'])
        ->name('reports.sales');

});


// ==========================================
// HALAMAN AWAL
// ==========================================

Route::get('/', function () {
    return redirect('/login');
});
