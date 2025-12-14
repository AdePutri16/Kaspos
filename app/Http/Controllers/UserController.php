<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kantor; // ⬅️ ambil model kantor
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * 🔹 Menampilkan daftar semua user
     */
    public function index()
    {
        $users = User::all();
        return view('admin.kelolapengguna', compact('users'));
    }

    /**
     * 🔹 Menampilkan form tambah user
     */
    public function create()
    {
        // ⬅️ Ambil semua kantor untuk dropdown
        $kantors = Kantor::all();

        return view('admin.kelolauser', compact('kantors'));
    }

    /**
     * 🔹 Menyimpan user baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'hak_akses' => 'required|in:KCP,SPV',
            'nippos' => 'required|string|unique:users,nippos',
            'password' => 'required|min:6|confirmed',

            // Jika hak akses KCP → wajib pilih kantor
            'kantor_cabang' => 'required_if:hak_akses,KCP|nullable|string|max:255',
        ]);

        // Jika bukan KCP → isi "-"
        $kantor_cabang = $request->hak_akses === 'KCP'
            ? $request->kantor_cabang
            : '-';

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'hak_akses' => $request->hak_akses,
            'kantor_cabang' => $kantor_cabang,
            'nippos' => $request->nippos,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.kelolapengguna')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * 🔹 Halaman profil user (yang login)
     */
    public function showProfile()
    {
        $user = auth()->user();
        return view('user.profil', compact('user'));
    }

    /**
     * 🔹 Update data profil user
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->nama_lengkap = $request->nama_lengkap;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * 🔹 Dashboard Admin
     */
    public function dashboard()
    {
        return view('admin.dashboard_admin');
    }

    /**
     * 🔹 Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.kelolapengguna')
            ->with('success', 'User berhasil dihapus.');
    }
}
