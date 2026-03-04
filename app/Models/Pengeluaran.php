<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';
    protected $primaryKey = 'pengeluaranid';
    public $incrementing = true; // karena pakai increments()
    protected $keyType = 'int';

    protected $fillable = ['namabahan', 'harga'];

    // Relasi ke tabel bahan (Many to One)
    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'bahanid', 'bahanid');
    }
}
