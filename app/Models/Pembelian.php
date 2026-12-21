<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    public $timestamps = false;
    protected $fillable = [
        'no_bukti_pembelian',
        'tanggal_pembelian',
        'supplier_id'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }
}
