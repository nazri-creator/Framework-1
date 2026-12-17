@extends('layouts.app')
@section('title')
    Edit Supplier
@endsection
@section('titlepage')
    Edit Data
@endsection
@section('content')
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Data</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('supplier.update', ['id' => $supplier->id]) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label for="kode_supplier" class="form-label">Kode Supplier</label>
                            <input type="text" id="kode_supplier" name="kode_supplier"
                                class="form-control @error('kode_supplier') is-invalid @enderror"
                                placeholder="Kode Supplier"
                                value="{{ old('kode_supplier', $supplier->kode_supplier) }}">
                            @error('kode_supplier')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="nama_supplier" class="form-label">Nama Supplier</label>
                            <input type="text" id="nama_supplier" name="nama_supplier"
                                class="form-control @error('nama_supplier') is-invalid @enderror"
                                placeholder="Nama Supplier"
                                value="{{ old('nama_supplier', $supplier->nama_supplier) }}">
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
                                value="{{ old('alamat', $supplier->alamat) }}">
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
                                value="{{ old('no_hp', $supplier->no_hp) }}">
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