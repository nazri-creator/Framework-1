@extends('layouts.app')
@section('title') Store Data @endsection
@section('title')

<h1>Data Kategori Berhasil Disimpan</h1>
<table border="1" cellspacing="5">
    <tr>
        <td>Nama Produk</td>
        <td>:</td>
        <td>{{ $nama_kategori }}</td>
    </tr>
</table>
<a href="{{ route('kategori.create') }}">Kembali</a>
@endsection