<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama_lengkap' => 'Reza Choirun N',
            'username' => 'rezacn',
            'email' => 'rezacn@gmail.com',
            'role_id' => 1,
            'password' => Hash::make('password'),
        ]);
    }
}
