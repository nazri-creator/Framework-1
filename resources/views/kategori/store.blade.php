<h1>Kategori Berhasil di Simpan</h1>


    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>


 <table border="1" cellpadding="7" cellspacing="0">
    <tr width="100%">
        <td>Nama Kategori</td>
        <td>:</td>
        <td>{{ $nama_kategori }}</td>
    </tr>
    </table>    
</form>