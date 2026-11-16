<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index(request $request)
    {
        // $nama_kategori = $request->nama_kategori;
        // // $kategori = DB::table('kategori')->get();
        // $query = DB::table('kategori');
        // if ($nama_kategori != "") {
        //     $query->where('nama_kategori', 'like', '%' . $nama_kategori . '%');
        // }
        // $kategori = $query -> paginate(5);
        $nama_kategori = $request->nama_kategori;
        $query = Kategori :: query();
        if($nama_kategori !=""){
            $query->where('nama_kategori', 'like', '%'. $nama_kategori. '%');
        }

        $kategori = $query -> paginate(5);
        return view('kategori.index', compact('kategori'));
    }

    public function edit($id)
    {
        $kategori = DB::table('kategori')->where('id', $id)->first();
        return view('kategori.edit', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $nama_kategori = $request->input('nama_kategori');
        try {
            // DB::table('kategori')->insert(
            //     [
            //         'nama_kategori' => $nama_kategori
            //     ]
            // );

            kategori::create([
                'nama_kategori'=>$nama_kategori
            ]);
            return redirect()->route('kategori.index')->with('success', 'Kategori Berhasil Di Simpan');
        } catch (Exception $e) {
            return redirect()->route('kategori.index')->with('error', 'Kategori Gagal Di Simpan');
        }
    }


    public function update(Request $request, $id)
    {

        $nama_kategori = $request->input('nama_kategori');
        try {
            // DB::table('kategori')->where('id', $id)->update([
            //     'nama_kategori' => $request->input('nama_kategori')
            // ]);\

            // $kategori = Kategori ::find($id);
            // $kategori -> update([
            //     'nama_kategori' => $nama_kategori
            // ]);

            Kategori :: where('id', $id)->update([
                'nama_kategori' => $nama_kategori
            ]);

            return redirect()->route('kategori.index')->with('success', 'Kategori Berhasil Di Update');
        } catch (Exception $e) {
            return redirect()->route('kategori.index')->with('error', 'Kategori Gagal Di Update');
        }
    }

    public function destroy($id) {
        try {
            
        Kategori :: where('id', $id)->delete();
            return redirect()->route('kategori.index')->with('success', 'Kategori Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('kategori.index')->with('error', 'Kategori Gagal Di Hapus');
        }
    }
}   
