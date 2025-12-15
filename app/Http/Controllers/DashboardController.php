<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $nama_role = ['Admin', 'Penilai'];
        $alternatif = Alternatif::count();
        $kriteria = Kriteria::count();
        $subkriteria = SubKriteria::count();

        // Pastikan Anda menggunakan relasi yang benar, misalnya `role` adalah nama relasi di model User
        $user = User::whereHas('role', function ($query) use ($nama_role) {
            $query->whereIn('nama_role', $nama_role);
        })->count();

        return view('menu.dashboard', compact('alternatif', 'kriteria', 'subkriteria', 'user'));
    }
}
