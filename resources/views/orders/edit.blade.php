@extends('layouts.app')

@section('title', 'Edit Pesanan - Toko Sederhana')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                Edit Data Pesanan
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Pelanggan</label>
                        <select name="customer_id" id="customer_id"
                                class="form-select @error('customer_id') is-invalid @enderror">
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->nama_pelanggan }} ({{ $customer->no_hp }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Produk</label>
                        <select name="product_id" id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $order->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->nama_produk }} — Rp {{ number_format($product->harga, 0, ',', '.') }} (Stok: {{ $product->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Beli</label>
                        <input type="number" name="jumlah" id="jumlah" min="1"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               value="{{ old('jumlah', $order->jumlah) }}">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pesan" class="form-label">Tanggal Pesan</label>
                        <input type="date" name="tanggal_pesan" id="tanggal_pesan"
                               class="form-control @error('tanggal_pesan') is-invalid @enderror"
                               value="{{ old('tanggal_pesan', $order->tanggal_pesan) }}">
                        @error('tanggal_pesan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Pesanan</label>
                        <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror">
                            @foreach (['Pending', 'Diproses', 'Selesai', 'Dibatalkan'] as $statusOption)
                                <option value="{{ $statusOption }}"
                                    {{ old('status', $order->status) == $statusOption ? 'selected' : '' }}>
                                    {{ $statusOption }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Update Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection