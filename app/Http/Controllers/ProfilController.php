<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    // 🔹 Tampilkan profil user
    public function index()
    {
        $user = Auth::user();
        return view('user.profil', compact('user'));
    }

    // 🔹 Update profil user
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'password_lama' => 'nullable|string',
            'password_baru' => [
                'nullable',
                'string',
                'confirmed',
                'min:6',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/[A-Z]/', $value)) $fail('Password harus mengandung minimal 1 huruf besar.');
                    if (!preg_match('/[a-z]/', $value)) $fail('Password harus mengandung minimal 1 huruf kecil.');
                    if (!preg_match('/[0-9]/', $value)) $fail('Password harus mengandung minimal 1 angka.');
                    if (!preg_match('/[\W_]/', $value)) $fail('Password harus mengandung minimal 1 simbol.');
                },
            ],
        ]);

        $user->nama_lengkap = $request->nama_lengkap;

        // Update password jika diisi
        if ($request->password_lama && $request->password_baru) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Kata sandi lama salah'])->withInput();
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
