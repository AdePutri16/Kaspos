<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('admin.kelola_kategori', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                // Validasi unik untuk kombinasi nama_kategori dan jenis
                Rule::unique('kategori')->where(function ($query) use ($request) {
                    return $query->where('jenis', $request->jenis);
                }),
            ],
            'jenis' => 'required|string',
        ], [
            'nama_kategori.unique' => 'Kategori dengan jenis yang sama sudah ada.',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('kelola.kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kelola.kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
