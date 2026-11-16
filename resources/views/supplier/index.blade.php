<h1>ini halaman supplier</h1>
@if (@session('success'))
    <h4 style="color:green">{{ session('success') }}</h4>
@endif

@if (@session('error'))
    <h4 style="color:red">{{ session('error') }}</h4>
@endif

    <a href="{{ route('product.index') }}">Produk |</a>
    <a href="{{ route('supplier.index') }}">Supplier |</a>
    <a href="{{ route('kategori.index') }}">Kategori</a> <br>

<a href="{{ route('supplier.create') }}">Tambah Data</a> <br>

<table border="1" cellpadding="7" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Supplier</th>
            <th>Nama Supplier</th>
            <th>Contact</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($supplier as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->kode_supplier }}</td>
                <td>{{ $s->nama_supplier }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>{{ $s->alamat }}</td>
                <td>
                    <div style="display: flex; gap: 10px; ">
                        <a href="{{ route('supplier.edit', ['id' => $s->id]) }}">Edit</a> |
                        <form action="{{ route('supplier.delete', ['id' => $s->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
