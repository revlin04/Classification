<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function proseslogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek kredensial
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Jika berhasil, lakukan login
            Auth::login($user);

            // Redirect ke dashboard
            return redirect()->route('dashboard');
        } else {
            // Jika gagal, simpan pesan peringatan ke session
            Session::flash('warning', 'Email atau password salah');

            // Redirect kembali ke halaman login
            return redirect()->route('login');
        }
    }

    public function proseslogout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
