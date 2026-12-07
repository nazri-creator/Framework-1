@extends('layouts.app')
@section('title')
    Halaman Supplier
@endsection
@section('titlepage')
    Halaman Supplier
@endsection
@section('content')
    @if (@session('success'))
        <h4 style="color:green">{{ session('success') }}</h4>
    @endif

    @if (@session('error'))
        <h4 style="color:red">{{ session('error') }}</h4>
    @endif
    <div class="row mb-2">
        <div class="col">
            <a href="{{ route('supplier.create') }}" class="btn btn-primary mb-2">Tambah Data</a> <br>
        </div>
    </div>

<<<<<<< HEAD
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
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->kode_supplier }}</td>
                            <td>{{ $s->nama_supplier }}</td>
                            <td>{{ $s->no_hp }}</td>
                            <td>{{ $s->alamat }}</td>
                            <td>
                                <div style="display: flex; gap: 10px; ">
                                    <a href="{{ route('supplier.edit', ['id' => $s->id]) }}">Edit</a> |
                                    <form action="{{ route('supplier.delete', ['id' => $s->id]) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
=======
<h1>ini halaman supplier</h1>
@if (session('success'))
    <h4 style="color:green">{{ session('success') }}</h4>
@endif

@if (session('error'))
    <h4 style="color:red">{{ session('error') }}</h4>
@endif


<a href="{{ route('supplier.create') }}">Tambah Data</a> <br>

<table border="1" cellpadding="7" cellspacing="0">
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
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->kode_supplier }}</td>
                <td>{{ $s->nama_supplier }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>{{ $s->alamat }}</td>
                <td>
                    <div style="display: flex; gap: 10px; ">
                        <a href="{{ route('supplier.edit', ['id' => $s->id]) }}">Edit</a> |
                        <form action="{{ route('supplier.delete', ['id' => $s->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
>>>>>>> b04041d48ffa8438ca6900eff154b1c812fdc05d
