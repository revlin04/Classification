<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

class PerhitunganController extends Controller
{
    private function data()
    {
        $result = Penilaian::select(
            "kriterias.kode_kriteria as kode_kriteria",
            "kriterias.nama_kriteria as nama_kriteria",
            "alternatifs.nama_lengkap as nama_lengkap",
            "sub_kriterias.bobot as bobot_parameter",
            "penilaians.nilai as nilai_parameter"
        )
            ->join("kriterias", "kriterias.kode_kriteria", "=", "penilaians.kode_kriteria")
            ->join("sub_kriterias", "sub_kriterias.id", "=", "penilaians.sub_kriteria_id")
            ->join("alternatifs", "alternatifs.id", "=", "penilaians.alternatif_id")
            ->get();

        $kriteria_ = Kriteria::select('kode_kriteria', 'nama_kriteria', 'bobot')->get();
        $kriteria_->map(function ($item) use ($kriteria_) {
            $item['normalisasi'] = ($item['bobot'] / $kriteria_->pluck('bobot')->sum());
            return $item;
        });

        $nilai = collect();
        foreach ($result->groupBy('nama_lengkap') as $keys => $value) {
            $total = collect();
            $bobot = collect();
            foreach ($value as $item) {
                $bobot->push($item->bobot_parameter);
                $total->push($item->bobot_parameter * $kriteria_->firstWhere('kode_kriteria', $item->kode_kriteria)->normalisasi);
            }
            $nilai->push(collect([
                'nama_lengkap' => $keys,
                'bobot_parameter' => $bobot,
                'nilai_parameter' => $total,
                'total' => $total->sum(),
            ]));
        }
        return collect(['kriteria' => $kriteria_, 'nilai' => $nilai]);
    }
    private function dataAsli()
    {
        // ambil semua nilai dari tabel nilai
        $dataAsli = Penilaian::get();
        return $dataAsli;
    }


    private function parameter()
    {
        $nilaiParameter = Penilaian::select(
            "kriterias.kode_kriteria as kode_kriteria",
            "kriterias.nama_kriteria as nama_kriteria",
            "kriterias.jenis as tipe_kriteria",
            "alternatifs.nama_lengkap as nama_lengkap",
            "sub_kriterias.bobot as bobot_parameter",
        )
            ->join("kriterias", "kriterias.kode_kriteria", "=", "penilaians.kode_kriteria")
            ->join("sub_kriterias", "sub_kriterias.id", "=", "penilaians.sub_kriteria_id")
            ->join("alternatifs", "alternatifs.id", "=", "penilaians.alternatif_id")
            ->get();
        // dd($nilaiParameter[0]);
        return $nilaiParameter;
    }


    // step 1 normalisasi
    private function normalisasi()
    {
        // normalisasi kriteria
        $normalisasikriteria = Kriteria::select('kode_kriteria', 'nama_kriteria', 'bobot')->get();
        $normalisasikriteria->map(function ($item) use ($normalisasikriteria) {
            $item['normalisasi'] = round(($item['bobot'] / $normalisasikriteria->pluck('bobot')->sum()), 2);
            return $item;
        });
        return $normalisasikriteria;
    }

    // step 2 perhitungan nilai utility
    private function utility()
    {
        $utility = collect([]);
        $nilaiParameter = $this->parameter();

        // Step 2.1 mencari nilai max & min dari setiap kriteria
        $nilaiMax = [];
        $nilaiMin = [];

        $nilaiParameter->groupBy('nama_kriteria')->each(function ($item, $key) use (&$nilaiMax, &$nilaiMin) {
            $nilaiMax[$key] = $item->pluck('bobot_parameter')->max();
            $nilaiMin[$key] = $item->pluck('bobot_parameter')->min();
        });

        // Step 2.2 perhitungan nilai utility (benefit & cost)
        foreach ($nilaiParameter as $parameter) {
            $max = $nilaiMax[$parameter->nama_kriteria];
            $min = $nilaiMin[$parameter->nama_kriteria];
            $denominator = ($max - $min); // Penyebut

            // Cek apakah penyebut adalah nol
            if ($denominator == 0) {
                $nilaiUtility = 0; // atau berikan nilai default lain yang sesuai
            } else {
                if ($parameter->tipe_kriteria == 'Benefit') {
                    $nilaiUtility = round(($parameter->bobot_parameter - $min) / $denominator, 5);
                } else {
                    $nilaiUtility = round(($max - $parameter->bobot_parameter) / $denominator, 5);
                }
            }

            // Push hasil ke dalam collection
            $utility->push(collect([
                'nama_lengkap' => $parameter->nama_lengkap,
                'nama_kriteria' => $parameter->nama_kriteria,
                'nilai_utility' => $nilaiUtility,
                'max' => $max,
                'min' => $min,
                'bobot_parameter' => $parameter->bobot_parameter,
            ]));
        }

        return $utility;
    }


    // step 3 menghitung nilai akhir
    private function nilaiAkhir()
    {
        $nilai = collect([]);  // Koleksi untuk menyimpan nilai hasil perhitungan
        $nilaiAkhir = collect([]);  // Koleksi untuk menyimpan hasil akhir
        $utility = $this->utility();  // Data utility
        $normalisasi = $this->normalisasi();  // Data normalisasi

        // Loop untuk menghitung hasil utility dan normalisasi
        foreach ($utility as $key => $value) {
            $normalisasiKriteria = $normalisasi->firstWhere('nama_kriteria', $value['nama_kriteria'])->normalisasi;

            $nilai->push(collect([
                'nama_lengkap' => $value['nama_lengkap'],
                'nama_kriteria' => $value['nama_kriteria'],
                'normalisasi' => $normalisasiKriteria,
                'nilai_utility' => $value['nilai_utility'],
                'hasil' => $value['nilai_utility'] * $normalisasiKriteria,  // Perhitungan hasil
            ]));
        }

        // Kelompokkan hasil per orang (nama_lengkap) dan hitung sum-nya
        foreach ($nilai->groupBy('nama_lengkap') as $key => $value) {
            $sumUtility = $value->sum('hasil');  // Jumlahkan hasil per orang

            // Push hasil akhir ke koleksi
            $nilaiAkhir->push(collect([
                'nama_lengkap' => $key,
                'nilai_akhir' => (float) $sumUtility  // Pastikan nilai akhir adalah numerik
            ]));
        }

        // Urutkan berdasarkan nilai_akhir dari terbesar ke terkecil
        return $nilaiAkhir->sortByDesc('nilai_akhir')->values();  // Mengurutkan hasil berdasarkan nilai_akhir
    }


    // step 4 perankingan
    private function ranking()
    {
        $nilaiAkhir = $this->nilaiAkhir();
        $ranking = $nilaiAkhir->sortByDesc('nilai_akhir')->values();
        $result = collect([]);
        foreach ($ranking as $key => $value) {
            $result->push(collect([
                'nama_lengkap' => $value['nama_lengkap'],
                'nilai_akhir' => $value['nilai_akhir'],
                'ranking' => $key + 1
            ]));
        }
        return $result;
    }

    public function index()
    {
        $data = $this->data();
        foreach ($data as $value) {
            if (count($value) == 0) {
                return redirect()->back()->with('status', 'warning')->with('pesan', "Tidak dapat melihat data Perhitungan jika terdapat data yang masih kosong!");
            }
        };

        return view('menu.perhitungan.index', [
            'kriteria_' => $data['kriteria'],
            'nilai' => $data['nilai'],
            'dataAsli' => $this->dataAsli(),
            'normalisasi' => $this->normalisasi(),
            'parameter' => $this->parameter(),
            'utility' => $this->utility(),
            'nilaiAkhir' => $this->nilaiAkhir(),
            'ranking' => $this->ranking(),

        ]);
    }

    public function perankingan()
    {
        return view('menu.perangkingan.index', [
            'nilaiAkhir' => $this->nilaiAkhir(),
            'ranking' => $this->ranking(),


        ]);
    }
    public function cetak()
    {
        $data = $this->data();
        foreach ($data as $value) {
            if (count($value) == 0) {
                return redirect()->back()->with('status', 'warning')->with('pesan', "Tidak dapat mencetak data Perhitungan jika terdapat data yang masih kosong!");
            }
        };

        $content = view(
            'menu.perangkingan.cetak',
            [
                'kriteria_' => $data['kriteria'],
                'nilai' => $data['nilai'],
                'dataAsli' => $this->dataAsli(), // untuk menampilkan data asli dari tabel nilai
                'normalisasi' => $this->normalisasi(),
                'parameter' => $this->parameter(),
                'utility' => $this->utility(),
                'nilaiAkhir' => $this->nilaiAkhir(),
                'ranking' => $this->ranking(),
            ]
        );
        // $html2pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [10, 5, 10, 0]);
        $html2pdf = new Html2Pdf('L', 'A4', 'en', true, 'UTF-8', [10, 5, 10, 0]);
        $html2pdf->pdf->SetTitle('Cetak Data Guru Terbaik');
        $html2pdf->writeHTML($content);
        $html2pdf->output("Guru Terbaik SDN Blimbing.pdf");
    }
}
