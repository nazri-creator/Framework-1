@extends('layouts.app')
@section('title')
    Halaman Produk
@endsection
@section('content')
    <h1>ini halaman produk</h1>
    @if (session('success'))
        <h4 style="color:green">{{ session('success') }}</h4>
    @endif

    @if (session('error'))
        <h4 style="color:red">{{ session('error') }}</h4>
    @endif


    <div class="row mb-2">
        <div class="col">
            <a href="{{ route('product.create') }}" class="btn btn-primary mb-2">Tambah Data</a> <br>
        </div>
    </div>

    <div style="margin-top: 10px; margin-bottom: 10px;">
        <form action="{{ route('product.index') }}" method="GET">
            <input type="text" name="nama_produk" placeholder="Cari Produk" value="{{ request('nama_produk') }}">

            {{-- <select name="id_kategori">
            <option value="">Pilih Kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ request('id_kategori') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select> --}}

            <button type="submit" class="btn btn-success mb-2">Cari</button>
        </form>

        <table border="1" cellpadding="7" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->kode_produk }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->harga }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>{{ $p->kategori->nama_kategori }}</td>
                        <td>
                            <div style="display: flex; gap: 10px; ">
                                <a href="{{ route('product.edit', ['id' => $p->id]) }}">Edit</a> |
                                <form action="{{ route('product.delete', ['id' => $p->id]) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="backround: none; border: none;">Hapus</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $produk->links() }}
@endsection
