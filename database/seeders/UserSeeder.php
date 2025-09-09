<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Data;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Data::create([
        'username' => 'admin',
        'email' => 'leejihoon@gmail.com',
        'password' => Hash::make('akuhebat8')
       ]);
    }
}
