<h1>ini halaman edit supplier </h1>

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

<form action="{{ route('supplier.update', ['id' => $supplier->id]) }}" method="POST">
    @csrf
    @method('PUT')
    <table>
        <tr>
            <td>Kode</td>
            <td><input type="text" name="kode_supplier" value="{{ $supplier->kode_supplier }}"></td>
        </tr>
        <tr>
            <td>Nama Supplier</td>
            <td><input type="text" name="nama_supplier" value="{{ $supplier->nama_supplier }}"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat" value="{{ $supplier->alamat }}"></td>
        </tr>
        <tr>
            <td>No HP</td>
            <td><input type="text" name="no_hp" value="{{ $supplier->no_hp }}"></td>
        </tr>
        <tr class="text-center">
            <td><input type="submit" value="Simpan"></td>
            <td><input type="reset" value="Reset"></td>
        </tr>
    </table>
</form>