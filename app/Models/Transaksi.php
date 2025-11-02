<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'barang_id',
        'jumlah',
        'total',
        'bayar',
        'kembalian'
    ];

    protected $table = "transaksis";

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
