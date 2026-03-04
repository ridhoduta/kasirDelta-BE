<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class UkuranSeeder extends Seeder
{
    public function run()
    {
        DB::table('ukuran')->insert([
            ['ukuran' => '2', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '3', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '4', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '5', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '6', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '7', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '8', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '9', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '10', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '11', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '12', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '13', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '14', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '15', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '16', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '17', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '18', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => '19', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => 'S', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => 'M', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => 'L', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => 'XL', 'created_at' => now(), 'updated_at' => now()],
            ['ukuran' => 'XXL', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}