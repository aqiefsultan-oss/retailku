<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $inputUsername = trim($request->username);
        $inputPassword = trim($request->password);

        // Pencarian case-insensitive berdasarkan username
        $user = DB::table('pengguna')
            ->whereRaw('LOWER(username) = ?', [strtolower($inputUsername)])
            ->first();

        if ($user) {
            if (Hash::check($inputPassword, $user->password) || $inputPassword === $user->password) {
                
                session([
                    'id_pengguna' => $user->id_pengguna,
                    'nama'        => $user->nama,
                    'username'    => $user->username,
                    'peran'       => $user->peran,
                    'id_lokasi'   => $user->id_lokasi,
                ]);

                return redirect('/dashboard');
            }
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}