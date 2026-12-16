<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = DB::table('supplier')->get();
        $supplier = DB::table('supplier')->paginate(5);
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
        $kode_supplier  = $request->input('kode_supplier');
        $nama_supplier  = $request->input('nama_supplier');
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
            return redirect()->route('supplier.index')->with('error', 'Supplier Gagal Di Simpan');
        }
    }

    public function update(Request $request, $id)
    {
        $kode_supplier  = $request->input('kode_supplier');
        $nama_supplier  = $request->input('nama_supplier');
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

        dd($e);
            return redirect()->route('supplier.index')->with('error', 'Supplier Gagal Di Update');
        }
    }

    public function destroy($id) {
        try {
            DB::table('supplier')->where('id', $id)->delete();
            return redirect()->route('supplier.index')->with('success', 'Supplier Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('supplier.index')->with('error', 'Supplier Gagal Di Hapus');
        }
    }
}
