<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kriterias')->insert([
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Kehadiran',
                'jenis'  => 'Cost',
                'bobot' => '25'
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Kedisiplinan',
                'jenis'  => 'Cost',
                'bobot' => '15'
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Penyampaian Materi',
                'jenis'  => 'Benefit',
                'bobot' => '15'
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Tanggung Jawab Mengajar',
                'jenis'  => 'Benefit',
                'bobot' => '15'
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Mengenal Peserta Didik',
                'jenis'  => 'Benefit',
                'bobot' => '10'
            ],
            [
                'kode_kriteria' => 'C6',
                'nama_kriteria' => 'Sikap Perilaku Mengajar',
                'jenis'  => 'Benefit',
                'bobot' => '10'
            ],
            [
                'kode_kriteria' => 'C7',
                'nama_kriteria' => 'Penguasaan Kelas',
                'jenis'  => 'Benefit',
                'bobot' => '10'
            ],
        ]);
    }
}
