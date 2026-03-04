<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangUkuran extends Model
{
    protected $table = 'barang_ukuran';
    protected $primaryKey = 'barangukuranid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['barangukuranid', 'barangid', 'ukuranid', 'harga'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barangid', 'barangid');
    }

    public function ukuran()
    {
        return $this->belongsTo(Ukuran::class, 'ukuranid', 'ukuranid');
    }
}
