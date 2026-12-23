<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'id_kasir',
        'id_pelanggan',
        'metode_pembayaran',
        'status_pesanan',
        'waktu_tanggal_transaksi',
        'tanggal_ambil',
        'qty_harga',
        'nominal',
        'kembalian',
    ];

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id');
    }

    public function kasir()
    {
        return $this->belongsTo(Pengguna::class, 'id_kasir', 'id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pengguna::class, 'id_pelanggan', 'id');
    }
}