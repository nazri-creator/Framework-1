@extends('layouts.app')
@section('title')
    Halaman Pelanggan
@endsection
@section('titlepage')
    Halaman Pelanggan
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Pelanggan</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" aria-label="Remove card">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-2">
                <div class="col">
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-2">Tambah Data</a>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col">
                    <form action="{{ route('pelanggan.index') }}" method="GET">
                        <div class="row">
                            <div class="col">
                                <input type="text" name="nama_pelanggan" placeholder="Cari Pelanggan"
                                    value="{{ request('nama_pelanggan') }}" class="form-control">
                            </div>

                            <div class="col">
                                <button type="submit" class="btn btn-success mb-2">Cari</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col">
                    <table border="1" cellpadding="7" cellspacing="0" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pelanggan as $p)
                                <tr>
                                    <td>{{ $pelanggan->firstItem() + $loop->index }}</td>
                                    <td>{{ $p->kode_pelanggan }}</td>
                                    <td>{{ $p->nama_pelanggan }}</td>
                                    <td>{{ $p->alamat_pelanggan }}</td>
                                    <td>{{ $p->no_hp }}</td>
                                    <td>
                                        <div style="display: flex; gap: 10px; ">
                                            <a href="{{ route('pelanggan.edit', ['id' => $p->id]) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="bi bi-pen"></i>
                                            </a>
                                            <form action="{{ route('pelanggan.delete', ['id' => $p->id]) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                                                    <i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            {{ $pelanggan->withQueryString()->links() }}
        </div>
    </div>
@endsection
