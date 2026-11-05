<h1>Ini Halaman Create</h1>
<form action="{{ route('product.store') }}" method="POST">
    @csrf
    <table>
    <tr>
        <td>Kode</td>
        <td><input type="text" name="kode_produk"></td>
    </tr>
    <tr>
        <td>Nama Produk</td>
        <td><input type="text" name="nama_produk"></td>
    </tr>
    <tr>
        <td>Harga</td>
        <td><input type="text" name="harga"></td>
    </tr>
    <tr>
        <td>Stok</td>
        <td><input type="text" name="stok"></td>
    </tr>
    <tr>
        <td>Kategori</td>
        <td>
            <select name="id_kategori">
            <option value="">Pilih Kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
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