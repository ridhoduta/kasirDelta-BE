<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class BarangSeeder extends Seeder
{
    public function run()
    {
        DB::table('barang')->insert([
            ['namabarang'=> 'baju putih pendek ', 'created_at'=> now(), ],
            ['namabarang'=> 'Baju Putih Panjang ', 'created_at'=> now(), ],
            ['namabarang'=> 'Baju Lurik Cowok ', 'created_at'=> now(), ],	
            ['namabarang'=> 'Baju Lurik Cewek ', 'created_at'=> now(), ],	
            ['namabarang'=> 'Baju Pramuka pendek ', 'created_at'=> now(), ],	
            ['namabarang'=> 'Baju Pramuka Panjang ', 'created_at'=> now(), ],		
            ['namabarang'=> 'Celana pendek Nagata ', 'created_at'=> now(), ],
            ['namabarang'=> 'Celana panjang ', 'created_at'=> now(), ],
            ['namabarang'=> 'Rok plisket pendek ', 'created_at'=> now(), ],
            ['namabarang'=> 'Rok plisket panjang ', 'created_at'=> now(), ] ,
            ['namabarang'=> 'Bleser Panjang ', 'created_at'=> now(), ] ,
            ['namabarang'=> 'Bleser Pendek ', 'created_at'=> now(), ] ,
            ['namabarang'=> 'Penggalang Pendek ', 'created_at'=> now(), ] ,
            ['namabarang'=> 'Penggalang Panjang ', 'created_at'=> now(), ] ,
            
        ]);
    }
}



