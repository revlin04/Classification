<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AlternatifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('alternatifs')->insert([
            [
                'nama_lengkap' => 'Hevy Cahyani',
                'username' => 'Hevy',
                'email' => 'hevy@gmail.com',

            ],
            [
                'nama_lengkap' => 'Siti Maisaroh, S.Si',
                'username' => 'Alyanp',
                'email' => 'alyanp@gmail.com',

            ],
            [
                'nama_lengkap' => 'Umi Sayyidah Ulfah, S.Pd',
                'username' => 'Siti',
                'email' => 'siti@gmail.com',

            ],
            [
                'nama_lengkap' => 'Izza Kumala Nur, S,Pd.I',
                'username' => 'Ahmad',
                'email' => 'ahmad@gmail.com',

            ],
            [
                'nama_lengkap' => 'Lia Fatmasari, S.Pd',
                'username' => 'Lina',
                'email' => 'lina@gmail.com',

            ],
        ]);
    }
}
