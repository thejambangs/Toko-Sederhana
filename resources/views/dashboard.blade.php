@extends('layouts.app')

@section('title', 'Dashboard - Toko Sederhana')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard Toko Sederhana</h3>
        <p class="text-muted mb-0">Ringkasan data katalog produk, pelanggan, dan transaksi pesanan.</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Buat Pesanan Baru
    </a>
</div>

<!-- Kartu Ringkasan Data -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Kategori</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalCategories }}</div>
                    <a href="{{ Route::has('categories.index') ? route('categories.index') : '#' }}"
                       class="small text-decoration-none">Lihat detail &rarr;</a>
                </div>
                <div class="fs-1 text-primary opacity-75">
                    <i class="bi bi-tags"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Produk</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalProducts }}</div>
                    <a href="{{ Route::has('products.index') ? route('products.index') : '#' }}"
                       class="small text-decoration-none text-success">Lihat detail &rarr;</a>
                </div>
                <div class="fs-1 text-success opacity-75">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 border-start border-info border-4 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Pelanggan</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalCustomers }}</div>
                    <a href="{{ route('customers.index') }}"
                       class="small text-decoration-none text-info">Lihat detail &rarr;</a>
                </div>
                <div class="fs-1 text-info opacity-75">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Pesanan</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalOrders }}</div>
                    <a href="{{ route('orders.index') }}"
                       class="small text-decoration-none text-warning">Lihat detail &rarr;</a>
                </div>
                <div class="fs-1 text-warning opacity-75">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel 5 Pesanan Terbaru -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-clock-history me-2"></i>5 Pesanan Terbaru</span>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-light btn-sm">Semua Pesanan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($order->tanggal_pesan)->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $order->customer->nama_pelanggan ?? '-' }}</td>
                            <td>{{ $order->product->nama_produk ?? '-' }}</td>
                            <td>{{ $order->jumlah }}</td>
                            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badgeClass = match($order->status) {
                                        'Pending'    => 'bg-warning text-dark',
                                        'Diproses'   => 'bg-info text-dark',
                                        'Selesai'    => 'bg-success',
                                        'Dibatalkan' => 'bg-danger',
                                        default      => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $order->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada transaksi pesanan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection