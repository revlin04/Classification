<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KriteriaController extends Controller
{


    public function index()
    {
        $kriteria = Kriteria::all();
        return view('menu.kriteria.index', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'kode_kriteria' => 'required|string',
            'nama_kriteria' => 'required|string',
            'jenis' => 'required|string',
            'bobot' => 'required|numeric' // Menggunakan 'numeric' bukan 'number'
        ]);

        try {
            $kriteria = new Kriteria();
            $kriteria->kode_kriteria = $request->kode_kriteria;
            $kriteria->nama_kriteria = $request->nama_kriteria;
            $kriteria->jenis = $request->jenis;
            $kriteria->bobot = $request->bobot;
            $kriteria->save(); // Tambahkan save() untuk menyimpan data
            return redirect()->back()->with('success', 'Data kriteria berhasil disimpan.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            die("Gagal");
        }
    }

    public function edit(Request $request)
    {
        $kode_kriteria = $request->kode_kriteria;
        $kriteria = Kriteria::where('kode_kriteria', $kode_kriteria)->firstOrFail();
        return view('menu.kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $kode_kriteria)
    {
        $this->validate($request, [
            'kode_kriteria' => 'required|string',
            'nama_kriteria' => 'required|string',
            'jenis' => 'required|string',
            'bobot' => 'required|numeric' // Menggunakan 'numeric' bukan 'number'
        ]);

        try {
            $kriteria = Kriteria::where('kode_kriteria', $kode_kriteria)->firstOrFail();
            $kriteria->update([
                'kode_kriteria' => $request->kode_kriteria,
                'nama_kriteria' => $request->nama_kriteria,
                'jenis' => $request->jenis,
                'bobot' => $request->bobot
            ]);

            return redirect()->back()->with('success', 'Data kriteria berhasil diupdate.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengupdate data kriteria.');
        }
    }


    public function delete($kode_kriteria)
    {
        try {
            $kriteria = Kriteria::where('kode_kriteria', $kode_kriteria)->firstOrFail();
            $kriteria->delete();
            return redirect()->back()->with('success', 'Data kriteria berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data kriteria. Silakan coba lagi.');
        }
    }
}
