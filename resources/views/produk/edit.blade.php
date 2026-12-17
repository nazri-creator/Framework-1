@extends('layouts.app')
@section('title')
    Edit Produk
@endsection
@section('titlepage')
    Edit Produk
@endsection
@section('content')
    <form action="{{ route('product.update', ['id' => $produk->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Input Data</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('product.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label for="" class="form-label">Kode Produk</label>
                                <input type="text" name="kode_produk"
                                    class="form-control @error('kode_produk') is-invalid @enderror"
                                    placeholder="Kode Produk" value="{{ $produk->kode_produk }}">
                                @error('kode_produk')
                                    <div class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="" class="form-label">Nama Produk</label>
                                <input type="text" name="nama_produk"
                                    class="form-control @error('nama_produk') is-invalid @enderror"
                                    placeholder="Nama Produk" value="{{ $produk->nama_produk }}">
                                @error('nama_produk')
                                    <div class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="" class="form-label">Stok</label>
                                <input type="number" name="stok"
                                    class="form-control @error('stok') is-invalid @enderror" placeholder="Stok"
                                    value="{{ $produk->stok }}">
                                @error('stok')
                                    <div class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="" class="form-label">Harga</label>
                                <input type="number" name="harga"
                                    class="form-control @error('harga') is-invalid @enderror" placeholder="Harga"
                                    value="{{ $produk->harga }}"">
                                @error('harga')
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
    </form>
@endsection
