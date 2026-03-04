<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahan';
    protected $primaryKey = 'bahanid';
    public $incrementing = true; // karena pakai increments()
    protected $keyType = 'int';

    protected $fillable = ['pesananid', 'namabahan', 'harga'];

    // Relasi ke tabel pengeluaran (One to Many)
    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class, 'bahanid', 'bahanid');
    }

    // Relasi ke tabel pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesananid', 'pesananid');
    }
}
