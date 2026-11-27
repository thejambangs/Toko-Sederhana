@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Selamat Datang, {{ Auth::user()->name }}!</h4>
        <p class="text-muted">Dashboard sementara untuk pengujian modul Autentikasi dan Katalog.</p>
        <hr>
        <a href="{{ route('categories.index') }}" class="btn btn-primary me-2">Kelola Kategori</a>
        <a href="{{ route('products.index') }}" class="btn btn-success">Kelola Produk</a>
    </div>
</div>
@endsection