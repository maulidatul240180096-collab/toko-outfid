<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'produk',
        'total',
        'status'
    ];
}