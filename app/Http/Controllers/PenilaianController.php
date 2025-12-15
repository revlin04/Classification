<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Alternatif;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkRole:Admin,Penilai']);
    }
    public function index()
    {
        $alternatif = Alternatif::with('penilaian.subkriteria', 'penilaian.user')->get();
        $kriteria = Kriteria::with('subkriteria')->orderBy('kode_kriteria')->get();
        $subKriteria = SubKriteria::all();

        // return response()->json($kriteria);
        return view('menu.penilaian.index', compact('alternatif', 'kriteria', 'subKriteria'));
    }

    public function store(Request $request)
    {
        $user_id = Auth::user()->id;

        // Validasi input
        $request->validate([
            'id_alternatif' => 'required',
            'sub_kriteria_id' => 'required|array',
            'sub_kriteria_id.*' => 'exists:sub_kriterias,id',
        ]);

        try {
            // Loop melalui setiap sub_kriteria_id dan simpan
            foreach ($request->sub_kriteria_id as $id_sub) {
                // Ambil bobot dari tabel sub_kriterias berdasarkan sub_kriteria_id
                $subKriteria = SubKriteria::find($id_sub);

                Penilaian::create([
                    'alternatif_id' => $request->id_alternatif,
                    'sub_kriteria_id' => $id_sub,
                    'kode_kriteria' => $subKriteria->kode_kriteria, // Ambil kode_kriteria dari sub_kriteria
                    'nilai' => $subKriteria->nama_sub, // Masukkan bobot sebagai nilai
                    'user_id' => $user_id,
                ]);
            }

            return redirect()->back()->with('success', 'Penilaian Berhasil Dilakukan.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi Kesalahan, Penilaian Gagal.');
        }
    }



    public function edit(Request $request)
    {
        $item = Alternatif::with('penilaian')->find($request->id);
        $kriteria = Kriteria::all();
        $subKriteria = SubKriteria::all();
        $penilaian = $item->penilaian; // Ambil data penilaian terkait

        return view('menu.penilaian.edit', compact('item', 'kriteria', 'subKriteria', 'penilaian'));
    }

    public function update(Request $request, $id)
    {
        $user_id = Auth::user()->id;

        // Validasi input
        $request->validate([
            'id_alternatif' => 'required',
            'sub_kriteria_id' => 'required|array',
            'sub_kriteria_id.*' => 'exists:sub_kriterias,id'
        ]);

        try {
            // Hapus penilaian lama berdasarkan id_alternatif
            Penilaian::where('alternatif_id', $request->id_alternatif)->delete();

            // Tambahkan penilaian baru berdasarkan data input
            foreach ($request->sub_kriteria_id as $id_sub) {
                // Ambil sub_kriteria untuk mendapatkan kode_kriteria dan bobot
                $subKriteria = SubKriteria::find($id_sub);

                Penilaian::create([
                    'alternatif_id' => $request->id_alternatif,
                    'sub_kriteria_id' => $id_sub,
                    'kode_kriteria' => $subKriteria->kode_kriteria, // Menyimpan kode_kriteria dari sub_kriteria
                    'nilai' => $subKriteria->bobot, // Menyimpan nilai dari bobot sub_kriteria
                    'user_id' => $user_id
                ]);
            }

            return redirect()->back()->with('success', 'Penilaian Berhasil Diupdate.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Penilaian Gagal Diupdate.');
        }
    }
}
