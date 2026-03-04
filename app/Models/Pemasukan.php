<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pemasukkan';
    protected $primaryKey = 'pemasukanid';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['namapemesan', 'harga'];
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesananid', 'pesananid');
    }
}
