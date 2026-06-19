<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    // Relasi dengan Keranjang
    public function keranjang()
    {
        return $this->hasOne(Keranjang::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi dengan Transaksi
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pengguna', 'id_pengguna');
    }
}