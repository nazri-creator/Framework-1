<h1>ini halaman produk</h1>

<a href="{{ route('product.create') }}">Tambah Data</a> <br>

<table border="1" cellpadding="7" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Bengbeng</td>
            <td>Rp 2.500</td>
            <td>25</td>
            <td>
                <a href="{{ route('product.edit')}}" class="btn btn-sm btn-primary">Edit</a>
                <a href="#" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>
    </tbody>
</table>