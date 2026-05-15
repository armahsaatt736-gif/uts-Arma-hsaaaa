<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangHilang extends Model
{
    protected $table = 'barang_hilang';

    protected $fillable = [
        'nama_barang',
        'lokasi',
        'status',
        'kontak'
    ];
}