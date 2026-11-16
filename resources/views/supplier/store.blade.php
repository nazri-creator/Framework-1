<h1>Produk Berhasil di Simpan</h1>

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

 <table border="1" cellpadding="7" cellspacing="0">
    <tr>
        <td>Kode</td>
        <td>:</td>
        <td>{{ $kode_supplier }}</td>
    </tr>
    <tr width="100%">
        <td>Nama Supplier</td>
        <td>:</td>
        <td>{{ $nama_supplier }}</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>{{ $alamat }}</td>
    </tr>
    <tr>
        <td>No. HP</td>
        <td>:</td>
        <td>{{ $no_hp }}</td>
    </tr>
    </table>    
</form>