<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'detailid';
    public $timestamps = true;

    protected $fillable = [
        'pesananid',
        'barangid',
        'ukuran',
        'namapesanan',
        'jumlah',
        'hargatotal',
    ];

    // Relasi: Satu detail pesanan milik satu pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesananid', 'pesananid');
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barangid', 'barangid');
    }
    
}
