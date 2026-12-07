@extends('layouts.app')
@section('title') Dashboard @endsection
@section('content')

<div class="card mb-4">
    <div class="card-body">
        <h4 class="mb-1">Selamat datang di POS Nazri</h4>
    </div>
</div>

<div class="row mb-2">
    <div class="col-lg-3 col-6 mb-3">
        <a href="{{ route('kategori.index') }}" class="btn btn-primary w-100 py-4">
            <i class="bi bi-tags fs-3 d-block mb-1"></i> Kategori
        </a>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <a href="{{ route('product.index') }}" class="btn btn-success w-100 py-4">
            <i class="bi bi-box-seam fs-3 d-block mb-1"></i> Produk
        </a>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <a href="{{ route('supplier.index') }}" class="btn btn-warning w-100 py-4">
            <i class="bi bi-truck fs-3 d-block mb-1"></i> Supplier
        </a>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <a href="#" class="btn btn-danger w-100 py-4">
            <i class="bi bi-people fs-3 d-block mb-1"></i> Pelanggan
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><h3 class="card-title">Tambah Data Cepat</h3></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('kategori.create') }}" class="btn btn-outline-primary text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Kategori
                </a>
                <a href="{{ route('product.create') }}" class="btn btn-outline-success text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Produk
                </a>
                <a href="{{ route('supplier.create') }}" class="btn btn-outline-warning text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Supplier
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><h3 class="card-title">Panduan Singkat</h3></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <span class="badge text-bg-primary me-2">1</span>Buat kategori terlebih dahulu
                    </li>
                    <li class="list-group-item">
                        <span class="badge text-bg-success me-2">2</span>Tambahkan produk ke dalam kategori
                    </li>
                    <li class="list-group-item">
                        <span class="badge text-bg-warning me-2">3</span>Catat data supplier
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            Contoh Alert
        </div>
    </div>
</div>

@endsection