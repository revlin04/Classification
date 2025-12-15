<?php

namespace Database\Seeders;

use App\Models\SubKriteria;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubkriteriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // // Dummy data untuk kriteria Kehadiran
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C1', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C1',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C1',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C1',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);

        // // Dummy data untuk kriteria Kedisiplinan
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C2', // Kedisiplinan
        //         'nama_sub' => 'Sangat Disiplin',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C2',
        //         'nama_sub' => 'Disiplin',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C2',
        //         'nama_sub' => 'Cukup Disiplin',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C2',
        //         'nama_sub' => 'Kurang Disiplin',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);

        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C3', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C3',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C3',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C3',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C4', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C4',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C4',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C4',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C5', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C5',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C5',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C5',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C6', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C6',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C6',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C6',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
        // SubKriteria::insert([
        //     [
        //         'kode_kriteria' => 'C7', // Kehadiran
        //         'nama_sub' => 'Amat Baik',
        //         'bobot' => 100,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C7',
        //         'nama_sub' => 'Baik',
        //         'bobot' => 80,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C7',
        //         'nama_sub' => 'Cukup',
        //         'bobot' => 60,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'kode_kriteria' => 'C7',
        //         'nama_sub' => 'Kurang',
        //         'bobot' => 40,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
        foreach (['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7'] as $kode_kriteria) {
            SubKriteria::insert([
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Amat Baik',
                    'bobot' => 100,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Baik',
                    'bobot' => 80,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Cukup',
                    'bobot' => 60,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Kurang',
                    'bobot' => 40,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
