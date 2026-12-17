<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $nama_supplier = $request->nama_supplier;
        $query = DB::table('supplier');

        if ($nama_supplier != "") {
            $query->where('nama_supplier', 'like', '%' . $nama_supplier . '%');
        }

        $supplier = $query->paginate(5);
        return view('supplier.index', compact('supplier'));
    }

    public function edit($id)
    {
        $supplier = DB::table('supplier')->where('id', $id)->first();
        return view('supplier.edit', compact('id', 'supplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_supplier' => 'required|unique:supplier,kode_supplier|max:10',
            'nama_supplier' => 'required',
            'alamat'        => 'required',
            'no_hp'         => 'required|numeric',
        ], [
            'kode_supplier.unique' => 'Kode supplier sudah ada',
            'no_hp.numeric'        => 'No telepon wajib angka',
        ]);

        $kode_supplier = $request->input('kode_supplier');
        $nama_supplier = $request->input('nama_supplier');
        $alamat = $request->input('alamat');
        $no_hp = $request->input('no_hp');
        try {
            DB::table('supplier')->insert(
                [
                    'kode_supplier' => $kode_supplier,
                    'nama_supplier' => $nama_supplier,
                    'alamat' => $alamat,
                    'no_hp' => $no_hp
                ]
            );
            return redirect()->route('supplier.index')->with('success', 'Supplier Berhasil Di Simpan');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Supplier Gagal Di Simpan');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_supplier' => 'required|max:10|unique:supplier,kode_supplier,' . $id,
            'nama_supplier' => 'required',
            'alamat'        => 'required',
            'no_hp'         => 'required|numeric',
        ], [
            'kode_supplier.unique' => 'Kode supplier sudah ada',
            'no_hp.numeric'        => 'No telepon wajib angka',
        ]);

        $kode_supplier = $request->input('kode_supplier');
        $nama_supplier = $request->input('nama_supplier');
        $alamat = $request->input('alamat');
        $no_hp = $request->input('no_hp');
        try {
            DB::table('supplier')->where('id', $id)->update([
                'kode_supplier' => $kode_supplier,
                'nama_supplier' => $nama_supplier,
                'alamat' => $alamat,
                'no_hp' => $no_hp
            ]);

            return redirect()->route('supplier.index')->with('success', 'Supplier Berhasil Di Update');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Supplier Gagal Di Update');
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('supplier')->where('id', $id)->delete();
            return redirect()->route('supplier.index')->with('success', 'Supplier Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('supplier.index')->with('error', 'Supplier Gagal Di Hapus');
        }
    }
}