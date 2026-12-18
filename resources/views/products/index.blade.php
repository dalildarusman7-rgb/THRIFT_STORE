@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Daftar Pakaian</h3>
            <p class="text-muted mb-0">
                Kelola seluruh produk pakaian THRIFT STORE
            </p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Tambah Pakaian
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABEL PRODUK --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Foto</th>
                            <th>Kode Produk</th>
                            <th>Nama Pakaian</th>
                            <th>Kategori</th>
                            <th>Merek</th>
                            <th>Ukuran</th>
                            <th>Kondisi</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- FOTO PRODUK --}}
                                <td class="text-center">

                                    @php
                                        $photoPath = $product->photo
                                            ? 'storage/' . ltrim($product->photo, '/')
                                            : null;
                                    @endphp

                                    @if($photoPath)
                                        <img
                                            src="{{ asset($photoPath) }}"
                                            alt="{{ $product->name }}"
                                            width="75"
                                            height="75"
                                            style="object-fit:cover; border-radius:8px; border:1px solid #ddd;"
                                            onerror="this.onerror=null; this.parentElement.innerHTML='Foto tidak ditemukan';"
                                        >
                                    @else
                                        <span class="text-muted">
                                            Tidak ada foto
                                        </span>
                                    @endif

                                </td>

                                <td>{{ $product->code }}</td>

                                <td>{{ $product->name }}</td>

                                <td>
                                    {{ $product->category->name ?? '-' }}
                                </td>

                                <td>{{ $product->brand ?? '-' }}</td>

                                <td>{{ $product->size ?? '-' }}</td>

                                <td>{{ $product->condition }}</td>

                                <td>
                                    Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">

                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    Belum ada data pakaian.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3 text-muted">
                Total produk:
                <strong>{{ $products->count() }}</strong>
            </div>

        </div>
    </div>

</div>

@endsection
