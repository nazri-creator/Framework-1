@extends('layouts.app')
@section('title')
    Edit Pelanggan
@endsection
@section('titlepage')
    Edit Pelanggan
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
                    <h3 class="card-title">Input Data</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pelanggan.update', ['id' => $pelanggan->id]) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label for="kode_pelanggan" class="form-label">Kode Pelanggan</label>
                            <input type="text" id="kode_pelanggan" name="kode_pelanggan"
                                class="form-control @error('kode_pelanggan') is-invalid @enderror" placeholder="Kode Pelanggan"
                                value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}">
                            @error('kode_pelanggan')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                            <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                                class="form-control @error('nama_pelanggan') is-invalid @enderror" placeholder="Nama Pelanggan"
                                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
                            @error('nama_pelanggan')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="alamat_pelanggan" class="form-label">Alamat</label>
                            <textarea id="alamat_pelanggan" name="alamat_pelanggan"
                                class="form-control @error('alamat_pelanggan') is-invalid @enderror" placeholder="Alamat">{{ old('alamat_pelanggan', $pelanggan->alamat_pelanggan) }}</textarea>
                            @error('alamat_pelanggan')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="no_hp" class="form-label">No Telepon</label>
                            <input type="tel" id="no_hp" name="no_hp"
                                class="form-control @error('no_hp') is-invalid @enderror" placeholder="No Telepon"
                                value="{{ old('no_hp', $pelanggan->no_hp) }}">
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
