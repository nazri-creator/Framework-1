<h1>ini halaman kategori</h1>

@if (@session('success'))
    <h4 style="color:green">{{ session('success') }}</h4>
@endif

@if (@session('error'))
    <h4 style="color:red">{{ session('error') }}</h4>
@endif

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

<a href="{{ route('kategori.create') }}">Tambah Data</a><br>

<div style="margin-top: 10px; margin-bottom: 10px;">
    <form action="{{ route('kategori.index') }}" method="GET">
        <input type="text" name="nama_kategori" placeholder="Cari Kategori" value="{{ request('nama_kategori') }}">
        <button type="submit">Cari</button>
    </form>
</div>

<table border="1" cellpadding="7" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kategori as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->id }}</td>
                <td>{{ $k->nama_kategori }}</td>
                <td>
                    <div style="display: flex; gap: 10px; ">
                        <a href="{{ route('kategori.edit', ['id' => $k->id]) }}">Edit</a> |
                        <form action="{{route('kategori.delete', ['id' => $k->id])}}" method="POST"

                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="backround: none; border: none;">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $kategori->links()}}
