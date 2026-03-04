<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class BarangUkuranSeeder extends Seeder
{
    public function run()
    {
        DB::table('barang_ukuran')->insert([
            // baju putih pendek
            ['barangid' => 1, 'ukuranid' => 2,	'harga' => 33500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 3,	'harga' => 35000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 4,	'harga' => 36500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 5,	'harga' => 38000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 6,	'harga' => 39500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 7,	'harga' => 41000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 8,	'harga' => 42500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 9,	'harga' => 44000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 10,	'harga' => 45500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 11,	'harga' => 47000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 12,	'harga' => 48500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 13,	'harga' => 50000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 1, 'ukuranid' => 14,	'harga' => 51500, 'created_at' => now(), 'updated_at' => now()],		

            // baju putih panjang 
            ['barangid' => 2, 'ukuranid' => 2,	'harga'=> 35500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 3,    'harga'=> 37000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2,'ukuranid' => 4,	'harga'=> 38500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 5,	'harga'=> 40000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 6,	'harga'=> 41500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 7,	'harga'=> 43000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 8,	'harga'=> 44500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 9,	'harga'=> 46000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 10,	'harga'=> 47500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 11,	'harga'=> 49000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 12,	'harga'=> 50500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 13,	'harga'=> 52000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 2, 'ukuranid' => 14,	'harga'=> 53500, 'created_at' => now(), 'updated_at' => now()],

            // Baju Lurik Cowok (barandid = 3)
            ['barangid' => 3, 'ukuranid' => 1, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 2, 'harga' => 57000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 3, 'harga' => 60000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 4, 'harga' => 63000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 5, 'harga' => 66000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 6, 'harga' => 69000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 7, 'harga' => 72000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 8, 'harga' => 75000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 9, 'harga' => 78000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 10, 'harga' => 81000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 11, 'harga' => 84000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 12, 'harga' => 87000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 13, 'harga' => 90000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 3, 'ukuranid' => 14, 'harga' => 93000, 'created_at' => now(), 'updated_at' => now()],

            // Baju Lurik Cewek (Kebaya) (barandid = 4)
            ['barangid' => 4, 'ukuranid' => 1, 'harga' => 53000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 2, 'harga' => 56000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 3, 'harga' => 59000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 4, 'harga' => 62000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 5, 'harga' => 65000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 6, 'harga' => 68000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 7, 'harga' => 71000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 8, 'harga' => 74000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 9, 'harga' => 77000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 10, 'harga' => 80000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 11, 'harga' => 83000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 12, 'harga' => 86000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 13, 'harga' => 89000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 4, 'ukuranid' => 14, 'harga' => 92000, 'created_at' => now(), 'updated_at' => now()],

            // Baju Pramuka Pendek (barandid = 5)
            ['barangid' => 5, 'ukuranid' => 2, 'harga' => 37000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 3, 'harga' => 39000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 4, 'harga' => 40500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 5, 'harga' => 42000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 6, 'harga' => 43500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 7, 'harga' => 45000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 8, 'harga' => 46500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 9, 'harga' => 48000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 10, 'harga' => 49500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 11, 'harga' => 51000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 12, 'harga' => 52500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 13, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 5, 'ukuranid' => 14, 'harga' => 55500, 'created_at' => now(), 'updated_at' => now()],

            // Baju Pramuka Panjang (barandid = 6)
            ['barangid' => 6, 'ukuranid' => 2, 'harga' => 39000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 3, 'harga' => 40500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 4, 'harga' => 42000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 5, 'harga' => 43500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 6, 'harga' => 45000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 7, 'harga' => 46500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 8, 'harga' => 48000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 9, 'harga' => 49500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 10, 'harga' => 51000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 11, 'harga' => 52500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 12, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 13, 'harga' => 55500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 6, 'ukuranid' => 14, 'harga' => 57000, 'created_at' => now(), 'updated_at' => now()],
            // celana pendek nagata 
            ['barangid' => 7, 'ukuranid' => 2, 'harga' => 40000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 3, 'harga' => 41000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 4, 'harga' => 42000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 5, 'harga' => 43000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 6, 'harga' => 44000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 7, 'harga' => 45000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 7, 'ukuranid' => 15, 'harga' => 47000, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid' => 7, 'ukuranid' => 16, 'harga' => 49000, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid' => 7, 'ukuranid' => 17, 'harga' => 51000, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid' => 7, 'ukuranid' => 18, 'harga' => 53000, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid' => 7, 'ukuranid' => 19, 'harga' => 55000, 'created_at' => now(), 'updated_at' => now()], 

            // Celana Panjang (barandid = 8)
            ['barangid' => 8, 'ukuranid' => 2, 'harga' => 50000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 3, 'harga' => 51000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 4, 'harga' => 52000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 5, 'harga' => 53000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 6, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 7, 'harga' => 55000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 8, 'harga' => 57000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 9, 'harga' => 59000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 10, 'harga' => 61000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 11, 'harga' => 63000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 8, 'ukuranid' => 12, 'harga' => 65000, 'created_at' => now(), 'updated_at' => now()],

            // Rok Plisket Pendek (barandid = 9)
            ['barangid' => 9, 'ukuranid' => 2, 'harga' => 41000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 3, 'harga' => 42000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 4, 'harga' => 43000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 5, 'harga' => 44000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 6, 'harga' => 45000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 7, 'harga' => 46000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 8, 'harga' => 48000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 9, 'harga' => 50000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 10, 'harga' => 52000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 11, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 9, 'ukuranid' => 12, 'harga' => 56000, 'created_at' => now(), 'updated_at' => now()],

            // Rok Plisket Panjang (barandid = 10)
            ['barangid' => 10, 'ukuranid' => 2, 'harga' => 51000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 3, 'harga' => 52000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 4, 'harga' => 53000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 5, 'harga' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 6, 'harga' => 55000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 7, 'harga' => 56000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 8, 'harga' => 58000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 9, 'harga' => 60000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 10, 'harga' => 62000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 11, 'harga' => 64000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 10, 'ukuranid' => 12, 'harga' => 66000, 'created_at' => now(), 'updated_at' => now()],
            // / Bleser pdk
            ['barangid' => 12, 'ukuranid'=> 2 , 'harga'=> 37500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 3 , 'harga'=> 39000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 4 , 'harga'=> 40500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 5 , 'harga'=> 42000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 6 , 'harga'=> 43500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 7 , 'harga'=> 45000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 8 , 'harga'=> 46500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 9 ,'harga'=> 48000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 10, 'harga'=> 49500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 11, 'harga'=> 51000, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 12, 'harga'=> 52500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 13, 'harga'=> 54500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 14, 'harga'=> 56500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 15, 'harga'=> 58500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 16, 'harga'=> 60500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 17, 'harga'=> 62500, 'created_at' => now(), 'updated_at' => now()],
            ['barangid' => 12, 'ukuranid'=> 18, 'harga'=> 64500, 'created_at' => now(), 'updated_at' => now()],

            // Bleser pjg
            ['barangid'=> 11, 'ukuranid'=> 2 , 'harga'=> 39500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 3 , 'harga'=> 41000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 4 , 'harga'=> 42500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 5 , 'harga'=> 44000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 6 , 'harga'=> 45500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 7 , 'harga'=> 47000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 8 , 'harga'=> 48500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 9, 'harga'=> 50000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 10, 'harga'=> 51500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 11, 'harga'=> 53000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 12, 'harga'=> 54500, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 13, 'harga'=> 56000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 14, 'harga'=> 58000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 15, 'harga'=> 60000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 16, 'harga'=> 62000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 17, 'harga'=> 64000, 'created_at' => now(), 'updated_at' => now()],  
            ['barangid'=> 11, 'ukuranid'=> 18, 'harga'=> 66000, 'created_at' => now(), 'updated_at' => now()],  

            // Penggalang pdk
            ['barangid'=> 13, 'ukuranid'=>  6, 'harga'=> 44500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  7, 'harga'=> 46500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  8, 'harga'=> 48500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  9, 'harga'=> 50500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  10, 'harga'=> 52590, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  11, 'harga'=> 53500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  12, 'harga'=> 56500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  13, 'harga'=> 57500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  14, 'harga'=> 60500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  15, 'harga'=> 62500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  16, 'harga'=> 64500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  17, 'harga'=> 66500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 13, 'ukuranid'=>  18, 'harga'=> 68500, 'created_at' => now(), 'updated_at' => now()], 

            // Penggalang pjg
            ['barangid'=> 14, 'ukuranid'=> 6,   'harga'=> 47500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 14, 'ukuranid'=> 7,  'harga'=>  49500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 14, 'ukuranid'=> 8, 'harga'=>   51500, 'created_at' => now(), 'updated_at' => now()], 
            ['barangid'=> 14, 'ukuranid'=> 9, 'harga'=>  53500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 10, 'harga'=>  55500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 11, 'harga'=>  57500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 12, 'harga'=>  59500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 13, 'harga'=>  61500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 14, 'harga'=>  63500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 15, 'harga'=>  65500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 16, 'harga'=>  67500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 17, 'harga'=>  69500 , 'created_at' => now(), 'updated_at' => now()],
            ['barangid'=> 14, 'ukuranid'=> 18, 'harga'=>  71500 , 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}


// Bleser pdk
// ['barangid' => 12, 'ukuranid'=> 2  'harga'=> 37500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 3  'harga'=> 39000, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 4  'harga'=> 40500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 5  'harga'=> 42000, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 6  'harga'=> 43500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 7  'harga'=> 45000, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 8  'harga'=> 46500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 9 'harga'=> 48000, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 10 'harga'=> 49500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 11 'harga'=> 51000, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 12 'harga'=> 52500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 13 'harga'=> 54500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 14 'harga'=> 56500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 15 'harga'=> 58500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 16 'harga'=> 60500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 17 'harga'=> 62500, 'created_at' => now(), 'updated_at' => now()],
// ['barangid' => 12, 'ukuranid'=> 18 'harga'=> 64500, 'created_at' => now(), 'updated_at' => now()]

// Bleser pjg
// ['barangid'=> 11, 'ukuranid'=> 2 , 'harga'=> 39500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 3 , 'harga'=> 41000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 4 , 'harga'=> 42500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 5 , 'harga'=> 44000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 6 , 'harga'=> 45500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 7 , 'harga'=> 47000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 8 , 'harga'=> 48500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 9, 'harga'=> 50000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 10, 'harga'=> 51500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 11, 'harga'=> 53000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 12, 'harga'=> 54500, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 13, 'harga'=> 56000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 14, 'harga'=> 58000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 15, 'harga'=> 60000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 16, 'harga'=> 62000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 17, 'harga'=> 64000, 'created_at' => now(), 'updated_at' => now()],  
// ['barangid'=> 11, 'ukuranid'=> 18, 'harga'=> 66000, 'created_at' => now(), 'updated_at' => now()],  

// Penggalang pdk
// ['barangid'=> 13, 'ukuranid'=>  6, 'harga'=> 44.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  7, 'harga'=> 46.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  8, 'harga'=> 48.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  9, 'harga'=> 50.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  10, 'harga'=> 52.590, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  11, 'harga'=> 53.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  12, 'harga'=> 56.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  13, 'harga'=> 57.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  14, 'harga'=> 60.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  15, 'harga'=> 62.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  16, 'harga'=> 64.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  17, 'harga'=> 66.500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 13, 'ukuranid'=>  18, 'harga'=> 68.500, 'created_at' => now(), 'updated_at' => now()], 

// Penggalang pjg
// ['barangid'=> 14, 'ukuranid'=> 6,   'harga'=> 47500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 14, 'ukuranid'=> 7,  'harga'=>  49500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 14, 'ukuranid'=> 8, 'harga'=>   51500, 'created_at' => now(), 'updated_at' => now()], 
// ['barangid'=> 14, 'ukuranid'=> 9, 'harga'=>  53500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 10, 'harga'=>  55500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 11, 'harga'=>  57500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 12, 'harga'=>  59500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 13, 'harga'=>  61500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 14, 'harga'=>  63500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 15, 'harga'=>  65500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 16, 'harga'=>  67500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 17, 'harga'=>  69500 , 'created_at' => now(), 'updated_at' => now()],
// ['barangid'=> 14, 'ukuranid'=> 18, 'harga'=>  71500 , 'created_at' => now(), 'updated_at' => now()],


// Bleser pdk
// No  3   - 37.500
// No  4   - 39.000
// No  5   - 40.500
// No  6   - 42.000
// No  7   - 43.500
// No  8   - 45.000
// No  9   - 46.500
// No  10 - 48.000
// No  11 - 49.500
// No  12 - 51.000
// No  13 - 52.500
// No  14 - 54.500
// No  15 - 56.500
// No  16 - 58.500
// No  17 - 60.500
// No  18 - 62.500
// No  19 - 64.500
// Bleser pjg
// No  3   - 39.500
// No  4   - 41.000
// No  5   - 42.500
// No  6   - 44.000
// No  7   - 45.500
// No  8   - 47.000
// No  9   - 48.500
// No  10 - 50.000
// No  11 - 51.500
// No  12 - 53.000
// No  13 - 54.500
// No  14 - 56.000
// No  15 - 58.000
// No  16 - 60.000
// No  17 - 62.000
// No  18 - 64.000
// No  19 - 66.000
// Penggalang pdk
// No  7   - 44.500
// No  8   - 46.500
// No 9  - 48.500
// No  10 - 50.500
// No  11 - 52.590
// No  12 - 53.500
// No  13 - 56.500
// No 14 - 57.500
// No 15 - 60.500
// No  16 - 62.500
// No  17 - 64.500
// No 18 - 66.500
// No   19 - 68.500
// Penggalang pjg
// No  7   - 47.500
// No  8   - 49.500
// No  9   - 51.500
// No  10 - 53.500
// No  11 - 55.500
// No  12 - 57.500
// No  13 - 59.500
// No  14 - 61.500
// No  15 - 63.500
// No  16 - 65.500
// No  17 - 67.500
// No  18 - 69.500
// No  19 - 71.500