@extends('layouts.app')
@section('title')
    Halaman Pembelian
@endsection
@section('titlepage')
    Halaman Pembelian
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Pembelian</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" aria-label="Remove card">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-2">
                <div class="col">
                    <a href="{{ route('pembelian.create') }}" class="btn btn-primary mb-2">Tambah Data</a>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col">
                    <form action="{{ route('pembelian.index') }}" method="GET">
                        <div class="row">
                            <div class="col">
                                <input type="text" name="no_bukti_pembelian" placeholder="Cari No Bukti"
                                    value="{{ request('no_bukti_pembelian') }}" class="form-control">
                            </div>

                            <div class="col">
                                <button type="submit" class="btn btn-success mb-2">Cari</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col">
                    <table border="1" cellpadding="7" cellspacing="0" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Bukti</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Detail Barang</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pembelian as $b)
                                <tr>
                                    <td>{{ $pembelian->firstItem() + $loop->index }}</td>
                                    <td>{{ $b->no_bukti_pembelian }}</td>
                                    <td>{{ $b->tanggal_pembelian }}</td>
                                    <td>{{ $b->supplier->no_bukti_pembelian }}</td>
                                    <td>
                                        @foreach ($b->detail as $d)
                                            <div>{{ $d->produk->nama_produk }}: {{ $d->qty }} x {{ number_format($d->harga, 0, ',', '.') }}</div>
                                        @endforeach
                                    </td>
                                    <td>{{ number_format($b->detail->sum(fn($d) => $d->qty * $d->harga), 0, ',', '.') }}</td>
                                    <td>
                                        <div style="display: flex; gap: 10px; ">
                                            <a href="{{ route('pembelian.edit', ['id' => $b->id]) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="bi bi-pen"></i>
                                            </a>
                                            <form action="{{ route('pembelian.delete', ['id' => $b->id]) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pembelian ini?')">
                                                    <i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            {{ $pembelian->withQueryString()->links() }}
        </div>
    </div>
@endsection
