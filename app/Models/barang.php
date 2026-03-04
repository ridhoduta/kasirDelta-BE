<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'barangid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['barangid', 'namabarang'];

    public function barangUkuran()
    {
        return $this->hasMany(BarangUkuran::class, 'barangid', 'barangid');
    }
    public function detail_pesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'barangid', 'barangid');
    }

    public function ukuran()
    {
        return $this->belongsToMany(Ukuran::class, 'barang_ukuran', 'barangid', 'ukuranid')
                    ->withPivot('barangukuranid', 'harga')
                    ->withTimestamps();
    }
}

