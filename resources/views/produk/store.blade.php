<h1>Produk Berhasil di Simpan</h1>

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

 <table border="1" cellpadding="7" cellspacing="0">
    <tr>
        <td>Kode</td>
        <td>:</td>
        <td>{{ $kode_produk }}</td>
    </tr>
    <tr width="100%">
        <td>Nama Produk</td>
        <td>:</td>
        <td>{{ $nama_produk }}</td>
    </tr>
    <tr>
        <td>Harga</td>
        <td>:</td>
        <td>{{ $harga }}</td>
    </tr>
    <tr>
        <td>Stok</td>
        <td>:</td>
        <td>{{ $stok }}</td>
    </tr>
    </table>    
</form>