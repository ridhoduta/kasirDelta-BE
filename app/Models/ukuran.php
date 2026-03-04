<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ukuran extends Model
{
    protected $table = 'ukuran';
    protected $primaryKey = 'ukuranid';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $fillable = ['ukuranid', 'ukuran'];

    public function barangUkuran()
    {
        return $this->hasMany(BarangUkuran::class, 'ukuranid', 'ukuranid');
    }

    public function barang()
    {
        return $this->belongsToMany(Barang::class, 'barang_ukuran', 'ukuranid', 'barangid')
                    ->withPivot('barangukuranid', 'harga')
                    ->withTimestamps();
    }
}

