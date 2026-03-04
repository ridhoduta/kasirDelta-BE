<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
            'name' => 'kasir',
            'email' =>'kasirDelta@gmail.com',
            'role_id' => 1,
            'password' => Hash::make('kasir123')

            ],
            [
            'name' => 'admin',
            'email' =>'adminDelta@gmail.com',
            'role_id' => 2,
            'password' => Hash::make('admin123')

            ],
            [
            'name' => 'owner',
            'email' =>'ownerDelta@gmail.com',
            'role_id' => 3,
            'password' => Hash::make('owner123')

            ],
        ]);
    }

}
