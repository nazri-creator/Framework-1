<h1>ini halaman supplier</h1>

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
        <tr>
            <td>1</td>
            <td>SUP001</td>
            <td>PT. Sumber Makmur</td>
            <td>08123456789</td>
            <td>Jl. Raya No. 123</td>
            <td>
                <a href="{{ route('supplier.edit', ['id' => 1]) }}" class="btn btn-sm btn-primary">Edit</a>
                <a href="#" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>

        <tr>
            <td>2</td>
            <td>SUP002</td>
            <td>PT. Sumber Rejeki</td>
            <td>08124542789</td>
            <td>Jl. Raya No. 456</td>
            <td>
                <a href="{{ route('supplier.edit', ['id' => 2]) }}" class="btn btn-sm btn-primary">Edit</a>
                <a href="#" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>

        <tr>
            <td>3</td>
            <td>SUP003</td>
            <td>PT. Sumber Sejahtera</td>
            <td>08125678901</td>
            <td>Jl. Raya No. 789</td>
            <td>
                <a href="{{ route('supplier.edit', ['id' => 3]) }}" class="btn btn-sm btn-primary">Edit</a>
                <a href="#" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>

        <tr>
            <td>4</td>
            <td>SUP004</td>
            <td>PT. Sumber Makmur</td>
            <td>08963255889</td>
            <td>Jl. Raya No. 1011</td>
            <td>
                <a href="{{ route('supplier.edit', ['id' => 4]) }}" class="btn btn-sm btn-primary">Edit</a>
                <a href="#" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>
    </tbody>
</table>
