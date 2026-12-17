@extends('layouts.app')
@section('title')
    Tambah Produk
@endsection
@section('titlepage')
    Tambah Produk
@endsection
@section('content')
    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Input Data</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label for="" class="form-label">Kode Produk</label>
                            <input type="text" name="kode_produk"
                                class="form-control @error('kode_produk') is-invalid @enderror" placeholder="Kode Produk"
                                value="{{ old('kode_produk') }}">
                            @error('kode_produk')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="" class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk"
                                class="form-control @error('nama_produk') is-invalid @enderror" placeholder="Nama Produk"
                                value="{{ old('nama_produk') }}">
                            @error('nama_produk')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="" class="form-label">Harga</label>
                            <input type="text" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                placeholder="Harga" value="{{ old('harga') }}">
                            @error('harga')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="" class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                placeholder="Stok" value="{{ old('stok') }}">
                            @error('stok')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="" class="form-label">Kategori</label>
                            <select class="form-select @error('kode_produk') is-invalid @enderror" name="id_kategori">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
