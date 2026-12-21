<h5 class="mt-3">Detail Pembelian</h5>
@if ($errors->has('detail') || $errors->has('detail.*'))
    <div class="alert alert-danger" role="alert">
        @foreach (collect($errors->get('detail*'))->flatten() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="baris-detail">
        @foreach (array_values($rows) as $i => $row)
            <tr>
                <td>
                    <select name="detail[{{ $i }}][produk_id]" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produk as $p)
                            <option value="{{ $p->id }}" @selected(($row['produk_id'] ?? '') == $p->id)>{{ $p->nama_produk }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" name="detail[{{ $i }}][qty]" class="form-control" min="1"
                        value="{{ $row['qty'] ?? '' }}" required></td>
                <td><input type="number" name="detail[{{ $i }}][harga]" class="form-control" min="0"
                        value="{{ $row['harga'] ?? '' }}" required></td>
                <td><button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="bi bi-trash"></i></button></td>
            </tr>
        @endforeach
    </tbody>
</table>
<button type="button" class="btn btn-success btn-sm mb-3" id="tambah-baris">Tambah Barang</button>

<script>
    (() => {
        const tbody = document.getElementById('baris-detail');
        let nomor = tbody.rows.length;

        document.getElementById('tambah-baris').addEventListener('click', () => {
            const baris = tbody.rows[0].cloneNode(true);
            baris.querySelectorAll('select, input').forEach((el) => {
                el.name = el.name.replace(/\[\d+\]/, '[' + nomor + ']');
                el.value = '';
            });
            tbody.appendChild(baris);
            nomor++;
        });

        tbody.addEventListener('click', (e) => {
            if (e.target.closest('.hapus-baris') && tbody.rows.length > 1) {
                e.target.closest('tr').remove();
            }
        });
    })();
</script>
