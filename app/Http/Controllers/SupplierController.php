<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('supplier.index');
    }

    public function edit($id = "")
    {

        if ($id == 1) {
            $namaSupplier = 'PT. Sumber Makmur';
        } elseif ($id == 2) {
            $namaSupplier = 'PT. Sumber Rejeki';
        } elseif ($id == 3) {
            $namaSupplier = 'PT. Sumber Sejahtera';
        } elseif ($id == 4) {
            $namaSupplier = 'PT. Sumber Berkah';
        } else {
            $namaSupplier = "Supplier tidak di temukan";
        }
        return view('supplier.edit', compact('id', 'namaSupplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $kode_supplier  = $request->input('kode_supplier');
        $nama_supplier  = $request->input('nama_supplier');
        $alamat = $request->input('alamat');
        $no_hp = $request->input('no_hp');

        return view('supplier.store', compact('kode_supplier', 'nama_supplier', 'alamat', 'no_hp'));
    }
}
