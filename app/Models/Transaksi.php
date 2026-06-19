<?php

// ============================================
// File: app/Models/Transaksi.php
// ============================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'total_harga',
        'status_pembayaran',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'tanggal_transaksi' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function transaksiProduk()
    {
        return $this->hasMany(TransaksiProduk::class, 'id_transaksi', 'id_transaksi');
    }
}
