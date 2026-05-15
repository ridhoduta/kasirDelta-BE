<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'pesananid';
    public $timestamps = true;

    protected $fillable = [
        'tanggal',
        'totalharga',
        'snap_token',
        'pembayaran_status',
        'pengiriman_status',
    ];

    // Relasi: Satu pesanan memiliki banyak detail pesanan
    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'pesananid', 'pesananid');
    }
    public function bahan()
    {
        return $this->hasMany(Bahan::class, 'pesananid', 'pesananid');
    }
    public function pemasukan()
    {
        return $this->hasMany(Pemasukan::class, 'pesananid', 'pesananid');
    }
}
