@extends('layouts.app')
@section('title')
    Edit Pembelian
@endsection
@section('titlepage')
    Edit Pembelian
@endsection
@section('content')
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-10">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Input Data</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pembelian.update', ['id' => $pembelian->id]) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label for="no_bukti_pembelian" class="form-label">No Bukti Pembelian</label>
                            <input type="text" id="no_bukti_pembelian" name="no_bukti_pembelian"
                                class="form-control @error('no_bukti_pembelian') is-invalid @enderror" placeholder="No Bukti Pembelian"
                                value="{{ old('no_bukti_pembelian', $pembelian->no_bukti_pembelian) }}">
                            @error('no_bukti_pembelian')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="tanggal_pembelian" class="form-label">Tanggal Pembelian</label>
                            <input type="date" id="tanggal_pembelian" name="tanggal_pembelian"
                                class="form-control @error('tanggal_pembelian') is-invalid @enderror" placeholder="Tanggal Pembelian"
                                value="{{ old('tanggal_pembelian', $pembelian->tanggal_pembelian) }}">
                            @error('tanggal_pembelian')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select id="supplier_id" name="supplier_id"
                                class="form-select @error('supplier_id') is-invalid @enderror">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($supplier as $s)
                                    <option value="{{ $s->id }}" @selected(old('supplier_id', $pembelian->supplier_id) == $s->id)>{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        @include('pembelian.detail', ['rows' => old('detail', $pembelian->detail->toArray())])
                        <div class="mb-2">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-danger">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
