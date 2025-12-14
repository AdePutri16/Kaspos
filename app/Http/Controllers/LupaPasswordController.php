<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LupaPasswordController extends Controller
{
    // Halaman form lupa password
    public function index()
    {
        return view('admin.lupa_password');
    }

    // Proses update password
    public function update(Request $request)
    {
        $request->validate([
            'nippos' => 'required',
            'password' => [
                'required',
                'min:6',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ],
        ],[
            'password.regex' => 'Password harus mengandung huruf besar, angka, dan simbol.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // cek NIPPOS
        $user = User::where('nippos', $request->nippos)->first();

        if (!$user) {
            return back()->with('error', 'NIPPOS tidak ditemukan.');
        }

        // update password
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
    }
}
