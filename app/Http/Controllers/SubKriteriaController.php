<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubKriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();
        $subKriteria = SubKriteria::all();
        return view('menu.subkriteria.index', compact('kriteria', 'subKriteria'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'kode_kriteria' => 'required',
            'nama_sub' => 'required|string',
            'bobot' => 'required|numeric'
        ]);
        // dd($request->all()); // Cek data yang dikirimkan dari form


        try {
            $sub_kriteria = new SubKriteria();
            $sub_kriteria->kode_kriteria = $request->kode_kriteria;
            $sub_kriteria->nama_sub = $request->nama_sub;
            $sub_kriteria->bobot = $request->bobot;

            $sub_kriteria->save(); // Tambahkan save() untuk menyimpan data
            return redirect()->back()->with('success', 'Data Sub kriteria berhasil disimpan.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Data Sub kriteria Gagal disimpan.');
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $kriteria = Kriteria::all();
        $subkriteria = SubKriteria::where('id', $id)->firstOrFail();
        return view('menu.subkriteria.edit', compact('subkriteria', 'kriteria'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'kode_kriteria' => 'required',
            'nama_sub' => 'required|string',
            'bobot' => 'required|numeric'  // Menggunakan 'numeric' bukan 'number'
        ]);

        try {
            $sub_kriteria = SubKriteria::where('id', $id)->firstOrFail();
            $sub_kriteria->update([
                'kode_kriteria' => $request->kode_kriteria,
                'nama_sub' => $request->nama_sub,
                'bobot' => $request->bobot
            ]);

            return redirect()->back()->with('success', 'Data kriteria berhasil diupdate.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengupdate data kriteria.');
        }
    }

    public function delete($id)
    {
        try {
            $sub_kriteria = SubKriteria::where('id', $id)->firstOrFail();
            $sub_kriteria->delete();
            return redirect()->back()->with('success', 'Data kriteria berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data kriteria. Silakan coba lagi.');
        }
    }
}
