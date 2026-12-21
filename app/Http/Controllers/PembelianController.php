<?php

namespace App\Http\Controllers;

use App\Models\DetailPembelian;
use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\Supplier;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $no_bukti = $request->no_bukti_pembelian;
        $query = Pembelian::query()->with('supplier', 'detail.produk');
        if ($no_bukti != "") {
            $query->where('no_bukti_pembelian', 'like', '%' . $no_bukti . '%');
        }

        $pembelian = $query->paginate(5);
        return view('pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $data['supplier'] = Supplier::all();
        $data['produk'] = Produk::all();
        return view('pembelian.create', $data);
    }

    public function store(Request $request)
    {
        $no_bukti = $request->no_bukti_pembelian;
        $tanggal = $request->tanggal_pembelian;
        $supplier_id = $request->supplier_id;
        $produk_id = $request->produk_id;
        $qty = $request->qty;
        $harga = $request->harga;


        DB::beginTransaction();
        try {
            // Tahap 1
            $pembelian = Pembelian::create([
                'no_bukti_pembelian' => $no_bukti,
                'tanggal_pembelian' => $tanggal,
                'supplier_id' => $supplier_id
            ]);
            //Tahap 2
            foreach ($produk_id as $index => $produk_id) {
                $qty_detail = $qty[$index];
                $harga_detail = $harga[$index];

                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'produk_id' => $produk_id,
                    'qty' => $qty_detail,
                    'harga' => $harga_detail

                ]);

                Produk::where('id',$produk_id)->increment('stok',$qty_detail);
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }
    }

    public function edit($id)
    {
        $pembelian = Pembelian::with('detail')->findOrFail($id);
        $data['supplier'] = Supplier::all();
        $data['produk'] = Produk::all();
        return view('pembelian.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $data = $this->validasi($request, $id);
        $pembelian = Pembelian::findOrFail($id);
        try {
            DB::transaction(function () use ($pembelian, $data) {
                $pembelian->update(collect($data)->except('detail')->all());
                // detail lama diganti dengan isi form
                $pembelian->detail()->delete();
                $pembelian->detail()->createMany($data['detail']);
            });
            return redirect()->route('pembelian.index')->with('success', 'Pembelian Berhasil Di Update');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Pembelian Gagal Di Update');
        }
    }

    public function destroy($id)
    {
        try {
            Pembelian::where('id', $id)->delete();
            return redirect()->route('pembelian.index')->with('success', 'Pembelian Berhasil Di Hapus');
        } catch (Exception $e) {
            return redirect()->route('pembelian.index')->with('error', 'Pembelian Gagal Di Hapus');
        }
    }

    private function validasi(Request $request, $id = null)
    {
        return $request->validate([
            'no_bukti_pembelian' => 'required|max:30|unique:pembelian,no_bukti_pembelian,' . $id,
            'tanggal_pembelian'  => 'required|date',
            'supplier_id'        => 'required|exists:supplier,id',
            'detail'             => 'required|array|min:1',
            'detail.*.produk_id' => 'required|exists:produk,id',
            'detail.*.qty'       => 'required|integer|min:1|max:2147483647',
            'detail.*.harga'     => 'required|integer|min:0|max:2147483647',
        ], [
            'no_bukti_pembelian.unique' => 'No bukti sudah ada',
        ]);
    }
}
