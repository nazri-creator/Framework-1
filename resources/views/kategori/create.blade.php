@extends('layouts.app')
@section('title') Halaman Tambah Kategori @endsection
@section('content')


<h1>Ini Halaman Create</h1>


<form action="{{ route('kategori.store') }}" method="POST">
    @csrf
    <table>
        <tr>
            <td>Nama Kategori</td>
            <td><input type="text" name="nama_kategori" placeholder="Isi Kategori"></td>
        </tr>
        <tr class="text-center">
            <td><input type="submit" value="Simpan"></td>
            <td><input type="reset" value="Reset"></td>
        </tr>
    </table>
</form>
@endsection