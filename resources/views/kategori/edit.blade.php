<h1>ini halaman edit</h1>


    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

<form action="{{ route('kategori.update', ['id' => $kategori->id]) }}" method="POST">
    @csrf
    @method('PUT')
    <table>
    <tr>
        <td>Nama Kategori</td>
        <td><input type="text" name="nama_kategori" value="{{$kategori->nama_kategori}}"></td>
    </tr>
    <tr class="text-center">
        <td><input type="submit" value="Simpan"></td>
        <td><input type="reset" value="Reset"></td>
    </tr>
    </table>    
</form>