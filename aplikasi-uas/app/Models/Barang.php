<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'nama',
        'harga_beli',
        'harga_jual',
        'alamat_gambar',
        'deskripsi',
        'status_po',
    ];
}