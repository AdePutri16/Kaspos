<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nippos' => 'required|string',
            'password' => 'required|string',
        ]);

        // Login Admin hardcode
        if ($request->nippos === '99999' && $request->password === 'admin123') {
            $admin = (object)[
                'id' => 0,
                'nippos' => '99999',
                'hak_akses' => 'ADMIN',
                'kantor_cabang' => 'Admin'
            ];

            session(['user' => $admin]);

            return redirect()->route('admin.kelolapengguna')
                             ->with('success', 'Selamat datang Admin!');
        }

        // Login user biasa
        $user = User::where('nippos', $request->nippos)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'NIPPOS atau password salah!');
        }

        // Laravel login
        Auth::login($user);

        // ⬇️ WAJIB! Simpan user ke session untuk dashboard
        session(['user' => $user]);

        // Redirect berdasarkan hak akses
        if ($user->hak_akses === 'KCP') {
            return redirect()->route('user.dashboard')->with('success', 'Selamat datang, KCP!');
        } 
        elseif ($user->hak_akses === 'SPV') {
            return redirect()->route('spv.dashboard')->with('success', 'Selamat datang, SPV!');
        } 
        else {
            return redirect()->route('admin.kelolapengguna')->with('success', 'Selamat datang, Admin!');
        }
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('user');

        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}
