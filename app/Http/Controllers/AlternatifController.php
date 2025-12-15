<?php

    namespace App\Http\Controllers;

    use App\Models\User;
    use App\Models\Alternatif;
    use App\Models\Kriteria;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Hash;
    use Maatwebsite\Excel\Facades\Excel;
    use App\Exports\AlternatifExport;
    use App\Imports\AlternatifImport;
    use Illuminate\Support\Facades\Validator;

    class AlternatifController extends Controller
    {

        public function index()
        {
            $alternatif = Alternatif::all();
            $kriteria = Kriteria::all();
            return view('menu.alternatif.index', compact('alternatif','kriteria'));
        }

        // public function store(Request $request)
        // {
        //     $this->validate($request, [
        //         'nama_lengkap' => 'required|string',
        //         'username' => 'required|string',
        //         'email' => 'required|email',
        //         'password' => 'required|string' // Menggunakan 'string' bukan 'password'
        //     ]);

        //     try {
        //         $alternatif = new Alternatif();
        //         $alternatif->nama_lengkap = $request->nama_lengkap;
        //         $alternatif->username = $request->username;
        //         $alternatif->email = $request->email;
        //         $alternatif->password = Hash::make($request->password); // Menggunakan $request->password
        //         $alternatif->save();

        //         return redirect()->back()->with('success', 'Data Alternatif berhasil ditambahkan.');
        //     } catch (\Exception $e) {
        //         Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
        //         return redirect()->back()->with('error', 'Gagal menambahkan data Alternatif.');
        //     }
        // }

        public function store(Request $request)
        {
            // Validasi input
            $this->validate($request, [
                'nama_lengkap' => 'required|string|max:191',
                'username' => 'required|string|max:191|unique:users,username|unique:alternatifs,username',
                'email' => 'required|email|unique:users,email|unique:alternatifs,email',

            ]);

            try {
                // Simpan data ke tabel alternatifs
                $alternatif = new Alternatif();
                $alternatif->nama_lengkap = $request->nama_lengkap;
                $alternatif->username = $request->username;
                $alternatif->email = $request->email;
                $alternatif->save();

                // Simpan data ke tabel users
                $user = new User();
                $user->nama_lengkap = $request->nama_lengkap;
                $user->username = $request->username;
                $user->email = $request->email;
                $user->password = Hash::make($request->password);
                $user->role_id = 3; // Sesuaikan ID role untuk 'Alternatif'
                $user->save();

                return redirect()->back()->with('success', 'Data Alternatif berhasil ditambahkan.');
            } catch (\Exception $e) {
                Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal menambahkan data Alternatif.');
            }
        }

        public function edit(Request $request)
        {
            $id = $request->id;
            $alternatif = Alternatif::where('id', $id)->firstOrFail();
            return view('menu.alternatif.edit', compact('alternatif'));
        }


        public function update(Request $request, $id)
        {
            // Validasi input
            $this->validate($request, [
                'nama_lengkap' => 'required|string|max:191',
                'username' => 'required|string|max:191|unique:alternatifs,username,' . $id,
                'email' => 'required|email|max:191|unique:alternatifs,email,' . $id,
                'password' => 'nullable|string|min:8' // Password bisa kosong jika tidak ingin mengubah
            ]);

            try {
                // Cari data Alternatif berdasarkan ID
                $alternatif = Alternatif::findOrFail($id);

                // Simpan email lama untuk mencari data User
                $oldEmail = $alternatif->email;

                // Update data pada tabel alternatif
                $alternatif->update([
                    'nama_lengkap' => $request->nama_lengkap,
                    'username' => $request->username,
                    'email' => $request->email
                ]);

                // Cari data User berdasarkan email lama
                $user = User::where('email', $oldEmail)->first();
                if ($user) {
                    $user->update([
                        'nama_lengkap' => $request->nama_lengkap,
                        'username' => $request->username,
                        'email' => $request->email
                    ]);

                    // Update password jika ada input baru
                    if ($request->filled('password')) {
                        $user->password = Hash::make($request->password);
                    }
                    $user->save();
                }

                return redirect()->back()->with('success', 'Data Alternatif berhasil diupdate.');
            } catch (\Exception $e) {
                Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal mengupdate data Alternatif.');
            }
        }



        public function delete($id)
        {
            try {
                // Cari data alternatif berdasarkan ID
                $alternatif = Alternatif::where('id', $id)->firstOrFail();

                // Hapus data terkait di tabel user
                User::where('email', $alternatif->email)->delete();

                // Hapus data alternatif
                $alternatif->delete();

                // Redirect dengan pesan sukses
                return redirect()->back()->with('success', 'Data Alternatif  berhasil dihapus.');
            } catch (\Exception $e) {
                // Jika terjadi error, log pesan error
                Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal menghapus data Alternatif.');
            }
        }

    public function export()
    {
        return Excel::download(new AlternatifExport, 'data_siswa_' . date('Y-m-d') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new AlternatifImport, $request->file('file'));

            return redirect()->back()->with('success', 'Data siswa berhasil diimport dari Excel!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();

            $errors = [];
            foreach ($failures as $failure) {
                $errors[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }

            return redirect()->back()->with('error', 'Gagal import: <br>' . implode('<br>', $errors));
        } catch (\Exception $e) {
            Log::error('Import Alternatif Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat import data.');
        }
    }
        public function resetpassword(Request $request, $email)
        {
            $password = Hash::make('password123');
            try {
                $resetpassword = User::where('email', $email)->firstOrFail();
                $resetpassword->update([
                    'password' => $password
                ]);
                return redirect()->back()->with('success', 'Password Alternatif  berhasil direset.');
            } catch (\Exception $e) {
                // Jika terjadi error, log pesan error
                Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal Password data Alternatif. ');
            }
        }
    }
