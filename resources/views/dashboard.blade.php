<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            margin: 25px 0 10px;
        }

        .menu-item {
            display: block;
            color: #cbd5e1;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 7px;
            text-decoration: none;
        }

        .menu-item.active,
        .menu-item:hover {
            background: #334155;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                <i class="bi bi-shop"></i> THRIFT STORE
            </div>

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}" class="menu-item active">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}" class="menu-item">
                <i class="bi bi-tags me-2"></i>
                Kategori Produk
            </a>

            <a href="{{ route('products.index') }}" class="menu-item">
                <i class="bi bi-bag me-2"></i>
                Data Produk
            </a>

            <a href="{{ route('stock.index') }}" class="menu-item">
                <i class="bi bi-box-seam me-2"></i>
                Manajemen Stok
            </a>

            <a href="{{ route('customers.index') }}" class="menu-item">
                <i class="bi bi-people me-2"></i>
                Data Pelanggan
            </a>

            <a href="{{ route('sales.index') }}" class="menu-item">
                <i class="bi bi-cart-check me-2"></i>
                Transaksi Penjualan
            </a>

            <a href="{{ route('reports.sales') }}" class="menu-item">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Laporan Penjualan
            </a>

            <div class="menu-title">AKUN</div>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-light w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>


        <!-- KONTEN UTAMA -->
        <div class="col-md-9 col-lg-10 main-content">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold">Dashboard</h3>

                    <p class="text-muted mb-0">
                        Selamat datang di Sistem Informasi THRIFT STORE.
                    </p>
                </div>

                <div class="text-end">
                    <strong>{{ Auth::user()->name }}</strong>

                    <div class="text-muted small">
                        Administrator
                    </div>
                </div>
            </div>


            <!-- SELAMAT DATANG -->
            <div class="alert alert-primary border-0">
                <h5>Selamat Datang, {{ Auth::user()->name }}!</h5>

                <p class="mb-0">
                    Kelola produk, persediaan barang, pelanggan,
                    dan transaksi penjualan toko thrift Anda.
                </p>
            </div>


            <!-- RINGKASAN TOKO -->
            <h5 class="fw-bold mb-3">Ringkasan Toko</h5>

            <div class="row g-3">

                <!-- TOTAL PRODUK -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">
                                    Total Produk
                                </p>

                                <h3 class="fw-bold">
                                    {{ number_format($totalProducts, 0, ',', '.') }}
                                </h3>

                                <small class="text-muted">
                                    Produk terdaftar
                                </small>
                            </div>

                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-bag"></i>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- TOTAL STOK -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">
                                    Total Stok
                                </p>

                                <h3 class="fw-bold">
                                    {{ number_format($totalStock, 0, ',', '.') }}
                                </h3>

                                <small class="text-muted">
                                    Barang tersedia
                                </small>
                            </div>

                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="bi bi-box-seam"></i>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- TOTAL PELANGGAN -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">
                                    Pelanggan
                                </p>

                                <h3 class="fw-bold">
                                    {{ number_format($totalCustomers, 0, ',', '.') }}
                                </h3>

                                <small class="text-muted">
                                    Pelanggan terdaftar
                                </small>
                            </div>

                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-people"></i>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- TOTAL PENJUALAN -->
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">
                                    Total Penjualan
                                </p>

                                <h3 class="fw-bold">
                                    Rp{{ number_format($totalSales, 0, ',', '.') }}
                                </h3>

                                <small class="text-muted">
                                    Akumulasi penjualan
                                </small>
                            </div>

                            <div class="stat-icon bg-danger-subtle text-danger">
                                <i class="bi bi-cash-stack"></i>
                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <!-- INFORMASI SISTEM -->
            <div class="card stat-card mt-4 p-4">

                <h5 class="fw-bold">Informasi Sistem</h5>

                <p class="text-muted mb-1">
                    Aplikasi Manajemen Penjualan Pakaian Bekas
                </p>

                <p class="mb-0">
                    <strong>Nama Aplikasi:</strong> THRIFT STORE
                </p>

                <p class="mb-0">
                    <strong>Pengguna:</strong> {{ Auth::user()->name }}
                </p>

                <p class="mb-0">
                    <strong>Status:</strong> Administrator
                </p>

            </div>

        </div>
    </div>
</div>

</body>
</html>
