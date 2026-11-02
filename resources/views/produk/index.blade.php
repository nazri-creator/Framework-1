<h1>ini halaman produk</h1>
@if (@session('success'))
    <h4 style="color:green">{{ session('success') }}</h4>
@endif

@if (@session('error'))
    <h4 style="color:red">{{ session('error') }}</h4>
@endif

<a href="{{ route('product.create') }}">Tambah Data</a> <br>

<table border="1" cellpadding="7" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produk as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->harga }}</td>
                <td>{{ $p->stok }}</td>
                <td>{{ $p->id_kategori }}</td>
                <td>
                <div style="display: flex; gap: 10px; ">
                    <a href="{{ route('product.edit', ['id' => $p->id]) }}">Edit</a> |
                    <a href="#">Hapus</a>
                </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
