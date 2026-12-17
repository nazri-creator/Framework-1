@extends('layouts.app')
@section('title')
    Halaman Supplier
@endsection
@section('titlepage')
    Halaman Supplier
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
            <h3 class="card-title">Data Supplier</h3>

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
                    <a href="{{ route('supplier.create') }}" class="btn btn-primary mb-2">Tambah Data</a>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col">
                    <form action="{{ route('supplier.index') }}" method="GET">
                        <div class="row">
                            <div class="col">
                                <input type="text" name="nama_supplier" placeholder="Cari Supplier"
                                    value="{{ request('nama_supplier') }}" class="form-control">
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
                                <th>Kode Supplier</th>
                                <th>Nama Supplier</th>
                                <th>Contact</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($supplier as $s)
                                <tr>
                                    <td>{{ $supplier->firstItem() + $loop->index }}</td>
                                    <td>{{ $s->kode_supplier }}</td>
                                    <td>{{ $s->nama_supplier }}</td>
                                    <td>{{ $s->no_hp }}</td>
                                    <td>{{ $s->alamat }}</td>
                                    <td>
                                        <div style="display: flex; gap: 10px; ">
                                            <a href="{{ route('supplier.edit', ['id' => $s->id]) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="bi bi-pen"></i>
                                            </a>
                                            <form action="{{ route('supplier.delete', ['id' => $s->id]) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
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
            {{ $supplier->withQueryString()->links() }}
        </div>
    </div>
@endsection
