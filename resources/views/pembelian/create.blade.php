@extends('layouts.app')
@section('title')
    Tambah Pembelian
@endsection
@section('titlepage')
    Tambah Pembelian
@endsection
@section('content')
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif
    <form id="form-pembelian" method="POST" action="{{ route('pembelian.store') }}">
        @csrf
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Pembelian</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-qr-code-scan"></i></span>
                                    <input type="text" class="form-control" name="no_bukti_pembelian"
                                        placeholder="No. Bukti Pembelian">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                    <input type="date" class="form-control" name="tanggal_pembelian">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <select name="supplier_id" class="form-select">
                                    <option value="">Pilih Supplier</option>
                                    @foreach ($supplier as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-save"></i> Simpan Pembelian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Keranjang Pembelian</h3>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-4">
                            <select id="produk_id" class="form-select">
                                <option value="">Pilih Produk</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}" data-kode="{{ $p->kode_produk }}"
                                        data-nama="{{ $p->nama_produk }}" data-harga="{{ $p->harga }}">
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <input type="text" id="qty" class="form-control" placeholder="Qty">
                        </div>
                        <div class="col-3">
                            <input type="text" id="harga" class="form-control" placeholder="Harga">
                        </div>
                        <div class="col-2">
                            <a id="btn-tambah" class="btn btn-primary w-100">Tambah</a>
                        </div>
                    </div>

                    <table class="table table-bordered mt-3" id="tabel-keranjang">
                        <thead>
                            <tr>
                                <th>Kode Produk</th>
                                <th>Nama Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="Keranjang">
                            <tr id="empty-row">
                                <td colspan="6" class="text-center text-muted">Belum ada item di keranjang</td>
                            </tr>
                    </table>
                </div>
            </div>
        </div>
        </div>
    </form>
@endsection

@push('myscript')
    <script>
        $("#btn-tambah").click(function() {
            let produkId = $("#produk_id").val();
            let produkSelected = $("#produk_id").find(":selected");
            let kode_produk = produkSelected.data('kode');
            let nama_produk = produkSelected.data('nama');
            let qty = $("#qty").val();
            let harga = $("#harga").val();
            let subtotal = parseInt(qty) * parseInt(harga);

            let rowkeranjang = `<tr>
                <td>${kode_produk}</td>
                <td>${nama_produk}</td>
                <td>${qty}</td>
                <td>${harga}</td>
                <td>${subtotal}</td>
                <td>
                    <input type="hidden" name="produk_id[]" value="${produkId}"/>
                    <input type="hidden" name="qty[]" value="${qty}"/>
                    <input type="hidden" name="harga[]" value="${harga}"/>
                    <a href="#" class="btn btn-danger btn-sm hapusbaris">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>`;

            $("#empty-row").remove();
            $("#Keranjang").append(rowkeranjang);
        });

        $("#Keranjang").on('click', '.hapusbaris', function() {
            $(this).closest('tr').remove();
        });

        $("#produk_id").change(function() {
            let produkSelected = $("#produk_id").find(":selected");
            let harga = produkSelected.data('harga');
            $("#harga").val(harga);
            $("#qty").val(1);
        });
    </script>
@endpush
