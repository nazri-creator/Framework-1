<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $produk = DB::table('produk')->get();
        return view('produk.index', compact('produk'));
    }

    public function edit($id)
    {

        $produk = DB::table('produk')->where('id', $id)->first();
        return view('produk.edit', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $kode_produk = $request->input('kode_produk');
        $nama_produk = $request->input('nama_produk');
        $harga = $request->input('harga');
        $stok = $request->input('stok');
        $id_kategori = $request->input('id_kategori');
        try {
            DB::table('produk')->insert(
                [
                    'kode_produk' => $kode_produk,
                    'nama_produk' => $nama_produk,
                    'harga' => $harga,
                    'stok' => $stok,
                    'id_kategori' => $id_kategori
                ]
            );
            return redirect()->route('product.index')->with('success', 'Produk Berhasil Di Simpan');
        } catch (Exception $e) {
            return redirect()->route('product.index')->with('error', 'Produk Gagal Di Simpan');
        }
    }

    public function update(Request $request, $id) {
        
        $kode_produk = $request->input('kode_produk');
        $nama_produk = $request->input('nama_produk');
        $harga = $request->input('harga');
        $stok = $request->input('stok');
        $id_kategori = $request->input('id_kategori');
        try {
            DB::table('produk')->where('id', $id)->update([
                'kode_produk' => $request->input('kode_produk'),
                'nama_produk' => $request->input('nama_produk'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok'),
                'id_kategori' => $request->input('id_kategori')
            ]);

            return redirect()->route('product.index')->with('success', 'Produk Berhasil Di Update');
        } catch (Exception $e) {
            dd($e);
            return redirect()->route('product.index')->with('error', 'Produk Gagal Di Update');
        }
    }

    public function destroy($id) {
        try {
            DB::table('produk')->where('id', $id)->delete();
            return redirect()->route('product.index')->with('success', 'Produk Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('product.index')->with('error', 'Produk Gagal Di Hapus');
        }
    }
}
