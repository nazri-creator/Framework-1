@extends('layouts.app')
@section('title')
    Edit Data
@endsection
@section('titlepage')
    Halaman Kategori
@endsection
@section('content')
    <form method="POST" action="{{ route('kategori.update', ['id' => $kategori->id]) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Input Data</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('kategori.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label for="" class="form-label">Nama Kategori</label>
                                <input type="text" name="nama_kategori"
                                    class="form-control @error('nama_kategori') is-invalid @enderror"
                                    placeholder="Nama Kategori" value="{{ $kategori->nama_kategori }}">
                                @error('nama_kategori')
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