<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';
    public $timestamps = false;
    protected $fillable = [
        'pembelian_id',
        'produk_id',
        'qty',
        'harga'
        ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
