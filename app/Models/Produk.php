<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'harga', 'stok', 'deskripsi', 'gambar'
    ];

    public function getStokUnitAttribute()
    {
        return $this->stok . ' kg';
    }
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
