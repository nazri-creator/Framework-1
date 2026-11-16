<h1>Ini Halaman Create</h1>

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

<form action="{{ route('supplier.store') }}" method="POST">
    @csrf
    <table>
    <tr>
        <td>Kode</td>
        <td><input type="text" name="kode_supplier"></td>
    </tr>
    <tr>
        <td>Nama Supplier</td>
        <td><input type="text" name="nama_supplier"></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td><input type="text" name="alamat"></td>
    </tr>
    <tr>
        <td>No. HP</td>
        <td><input type="text" name="no_hp"></td>
    </tr>
    <tr class="text-center">
        <td><input type="submit" value="Simpan"></td>
        <td><input type="reset" value="Reset"></td>
    </tr>
    </table>    
</form>