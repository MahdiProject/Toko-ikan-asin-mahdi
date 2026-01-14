<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['nama_pembeli', 'email', 'alamat', 'no_telepon', 'total_harga', 'status'];

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
