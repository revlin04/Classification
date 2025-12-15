<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkRole:Admin']);
    }
    public function index()
    {
        $nama_role = ['Admin', 'Penilai'];
        $role = Role::get();
        // Mengambil data users beserta role-nya
        $users = User::whereHas('role', function ($query) use ($nama_role) {
            $query->whereIn('nama_role', $nama_role);
        })->with('role')->get();

        return view('menu.user.index', compact('users', 'role'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_lengkap' => 'required|string',
            'username' => 'required|string',
            'email' => 'required|email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string',
        ]);
        try {

            $user = new User();
            $user->nama_lengkap = $request->nama_lengkap;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->role_id = $request->role_id;
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->back()->with('success', 'Data User berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan data user.');
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $role = Role::get();
        $user = User::where('id', $id)->firstOrFail();
        return view('menu.user.edit', compact('role', 'user'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'nama_lengkap' => 'required|string',
            'username' => 'required|string',
            'email' => 'required|email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string',
        ]);

        try {
            $user = User::where('id', $id)->firstOrFail();
            $user->update([
                'nama_lengkap' => $request->nama_lengkap,
                'username' => $request->username,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'password' => $request->password,
            ]);

            return redirect()->back()->with('success', 'Data User berhasil diupdate.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengupdate data User.');
        }
    }
    public function delete($id)
    {
        try {
            $user = User::where('id', $id)->firstOrFail();
            $user->delete();
            return redirect()->back()->with('success', 'Data User berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data User. Silakan coba lagi.');
        }
    }

    public function resetpassword(Request $request, $id)
    {
        $password = Hash::make('password123');
        try {
            $resetpassword = User::where('id', $id)->firstOrFail();
            $resetpassword->update([
                'password' => $password
            ]);
            return redirect()->back()->with('success', 'Password User berhasil direset.');
        } catch (\Exception $e) {
            // Jika terjadi error, log pesan error
            Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Password User Gagal direset. ');
        }
    }
}
