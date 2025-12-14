<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilSPVController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('spv.profil_spv', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'password_lama' => 'nullable|string',
            'password_baru' => 'nullable|string|confirmed|min:6',
        ]);

        // Jika ingin mengganti password
        if($request->password_lama || $request->password_baru){
            if(!$request->password_lama){
                return back()->withErrors(['password_lama' => 'Kata sandi lama wajib diisi!']);
            }
            if(!Hash::check($request->password_lama, $user->password)){
                return back()->withErrors(['password_lama' => 'Kata sandi lama salah!']);
            }
            if(!$request->password_baru){
                return back()->withErrors(['password_baru' => 'Kata sandi baru wajib diisi!']);
            }

            $user->password = Hash::make($request->password_baru);
        }

        // Update nama
        $user->nama_lengkap = $request->nama_lengkap;
        $user->save();

        return redirect()->route('spv.profil_spv')->with('success', 'Profil berhasil diperbarui!');
    }
}
