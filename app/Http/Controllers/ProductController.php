<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $nama_produk = $request->nama_produk;
        $id_kategori = $request->id_kategori;
        $query = DB::table('produk')->leftJoin('kategori', 'produk.id_kategori', '=', 'kategori.id')->select('produk.*', 'kategori.nama_kategori');
        $kategori = DB::table('kategori')->get();
        if ($nama_produk != "") {
            $query->where('nama_produk', 'like', '%' . $nama_produk . '%');
        }
        if ($id_kategori != "") {
            $query->where('produk.id_kategori', $id_kategori);
        }
        $produk = $query->paginate(5);

        return view('produk.index', compact('produk', 'kategori'));
    }

    public function edit($id)
    {
        $kategori = DB::table('kategori')->get();
        $produk = DB::table('produk')->where('id', $id)->first();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')->get();
        return view('produk.create', compact('kategori'));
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

    public function update(Request $request, $id)
    {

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

    public function destroy($id)
    {
        try {
            DB::table('produk')->where('id', $id)->delete();
            return redirect()->route('product.index')->with('success', 'Produk Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('product.index')->with('error', 'Produk Gagal Di Hapus');
        }
    }
}
