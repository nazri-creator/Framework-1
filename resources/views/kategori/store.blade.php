@extends('layouts.app')
@section('title') Halaman Kategori @endsection
@section('content')

<h1>Kategori Berhasil di Simpan</h1>



 <table border="1" cellpadding="7" cellspacing="0">
    <tr width="100%">
        <td>Nama Kategori</td>
        <td>:</td>
        <td>{{ $nama_kategori }}</td>
    </tr>
    </table>    
</form>
@endsection