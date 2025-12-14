<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kantor;

class KantorController extends Controller
{
    // Halaman daftar kantor
    public function index()
    {
        $kantor = Kantor::all();
        return view('admin.kelola_kantor', compact('kantor'));
    }

    // Simpan kantor baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kantor' => 'required|unique:kantor,nama_kantor_cabang',
            'nopen' => 'nullable|unique:kantor,nopen'
        ], [
            'nama_kantor.unique' => 'Nama kantor cabang ini sudah terdaftar.',
            'nopen.unique' => 'Nopen ini sudah terdaftar.'
        ]);

        Kantor::create([
            'nama_kantor_cabang' => $request->nama_kantor,
            'nopen' => $request->nopen
        ]);

        return redirect()->back()->with('success', 'Kantor cabang berhasil ditambahkan.');
    }

    // Hapus kantor
    public function destroy($id)
    {
        $kantor = Kantor::findOrFail($id);
        $kantor->delete();

        return redirect()->back()->with('success', 'Kantor cabang berhasil dihapus.');
    }
}
