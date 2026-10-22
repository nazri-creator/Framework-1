<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('produk.index');
    }

    public function edit($id="") {

        if ($id == 1) {
            $namaProduk = 'Bengbeng';
        } elseif ($id == 2) {
            $namaProduk = 'chocolatos';
        } elseif ($id == 3) {
            $namaProduk = 'Taro';
        } elseif ($id == 4) {
            $namaProduk = 'Le Mineral';
        } else {
            $namaProduk = "Product tidak di temukan";
        }
        return view('produk.edit', compact('id','namaProduk'));
    }

    public function create() {
        return view('produk.create');
    }

    public function store(Request $request) {
        return view('produk.store');
    }

}

