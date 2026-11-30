@extends('layouts.app')
@section('title') Halaman Edit Produk @endsection
@section('content')



<h1>ini halaman edit</h1>


<form action="{{ route('product.update', ['id' => $produk->id]) }}" method="POST">
    @csrf
    @method('PUT')
    <table>
        <tr>
            <td>Kode</td>
            <td><input type="text" name="kode_produk" value="{{ $produk->kode_produk }}"></td>
        </tr>
        <tr>
            <td>Nama Produk</td>
            <td><input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"></td>
        </tr>
        <tr>
            <td>Harga</td>
            <td><input type="text" name="harga" value="{{ $produk->harga }}"></td>
        </tr>
        <tr>
            <td>Stok</td>
            <td><input type="text" name="stok" value="{{ $produk->stok }}"></td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td>
                <select name="id_kategori">
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" {{ $produk->id_kategori == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="text-center">
            <td><input type="submit" value="Simpan"></td>
            <td><input type="reset" value="Reset"></td>
        </tr>
    </table>
</form>
@endsection
