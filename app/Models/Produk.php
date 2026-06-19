<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false; // Karena tabel menggunakan tanggal_ditambahkan
    
    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'url_gambar'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'tanggal_ditambahkan' => 'datetime'
    ];

    // Relasi dengan Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Relasi dengan Keranjang Produk
    public function keranjangProduk()
    {
        return $this->hasMany(KeranjangProduk::class, 'id_produk', 'id_produk');
    }
}