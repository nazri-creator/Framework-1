@extends('layouts.app')
@section('title')
    Tambah Supplier
@endsection
@section('titlepage')
    Tambah Data
@endsection
@section('content')
    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Input Data</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('supplier.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label for="kode_supplier" class="form-label">Kode Supplier</label>
                            <input type="text" id="kode_supplier" name="kode_supplier"
                                class="form-control @error('kode_supplier') is-invalid @enderror" placeholder="Kode Supplier"
                                value="{{ old('kode_supplier') }}">
                            @error('kode_supplier')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="nama_supplier" class="form-label">Nama Supplier</label>
                            <input type="text" id="nama_supplier" name="nama_supplier"
                                class="form-control @error('nama_supplier') is-invalid @enderror" placeholder="Nama Supplier"
                                value="{{ old('nama_supplier') }}">
                            @error('nama_supplier')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" id="alamat" name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat"
                                value="{{ old('alamat') }}">
                            @error('alamat')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="no_hp" class="form-label">No Telepon</label>
                            <input type="tel" id="no_hp" name="no_hp"
                                class="form-control @error('no_hp') is-invalid @enderror" placeholder="No Telepon"
                                value="{{ old('no_hp') }}">
                            @error('no_hp')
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