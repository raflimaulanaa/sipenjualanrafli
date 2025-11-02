<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

class Barang extends Model
{
    protected $fillable = ['kode_barang', 'nama_barang', 'stock', 'harga_jual'];

    public function transaksi(): HasMany {
        return $this->hasMany(Transaksi::class, 'barang_id');
    }
}

