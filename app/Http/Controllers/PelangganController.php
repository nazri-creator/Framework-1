<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Exception;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $nama_pelanggan = $request->nama_pelanggan;
        $query = Pelanggan::query();
        if ($nama_pelanggan != "") {
            $query->where('nama_pelanggan', 'like', '%' . $nama_pelanggan . '%');
        }

        $pelanggan = $query->paginate(5);
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        try {
            Pelanggan::create($data);
            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Di Simpan');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Pelanggan Gagal Di Simpan');
        }
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validasi($request, $id);
        try {
            Pelanggan::where('id', $id)->update($data);
            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Di Update');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Pelanggan Gagal Di Update');
        }
    }

    public function destroy($id)
    {
        try {
            Pelanggan::where('id', $id)->delete();
            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('pelanggan.index')->with('error', 'Pelanggan Gagal Di Hapus');
        }
    }

    private function validasi(Request $request, $id = null)
    {
        return $request->validate([
            'kode_pelanggan'   => 'required|max:10|unique:pelanggan,kode_pelanggan,' . $id,
            'nama_pelanggan'   => 'required|max:255',
            'alamat_pelanggan' => 'required',
            'no_hp'            => 'required|numeric|max_digits:15',
        ], [
            'kode_pelanggan.unique' => 'Kode pelanggan sudah ada',
            'no_hp.numeric'         => 'No telepon wajib angka',
        ]);
    }
}
