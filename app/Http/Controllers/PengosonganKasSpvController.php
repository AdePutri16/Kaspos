<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengosonganKas;

class PengosonganKasSpvController extends Controller
{
    /**
     * Menampilkan data pengosongan kas (default: hari ini)
     * Bisa difilter berdasarkan tanggal
     */
    public function index(Request $request)
    {
        // Ambil tanggal dari input filter
        $tanggal = $request->input('tanggal');

        // Jika tidak ada input → pakai tanggal hari ini
        if (!$tanggal) {
            $tanggal = now()->toDateString();
        }

        // Ambil data berdasarkan tanggal
        $data = PengosonganKas::with('user')
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('spv.PengosonganKasSpv', [
            'pengosonganKas' => $data,
            'tanggal' => $tanggal, // kirim ke blade untuk ditampilkan di input
        ]);
    }

    /**
     * Menampilkan detail satu pengosongan kas
     */
    public function show($id)
    {
        $data = PengosonganKas::with('user')->findOrFail($id);

        return view('spv.PengosonganKasDetail', [
            'data' => $data
        ]);
    }

    /**
     * Menampilkan form edit pengosongan kas
     */
    public function edit($id)
    {
        $data = PengosonganKas::findOrFail($id);

        return view('spv.PengosonganKasEdit', [
            'data' => $data
        ]);
    }

    /**
     * Menyimpan perubahan
     */
    public function update(Request $request, $id)
    {
        $data = PengosonganKas::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'kas_hari_ini' => 'required|numeric',
            'kas_setor' => 'required|numeric',
            'panjar_bpm' => 'required|numeric',
            'amprah_hari_ini' => 'nullable|numeric',
            'materai_total' => 'nullable|numeric',
            'prangko_total' => 'nullable|numeric',
            'kartu_pos_total' => 'nullable|numeric',
            'sampul_total' => 'nullable|numeric',
            'total_bpm' => 'nullable|numeric',
            'tunai' => 'nullable|numeric',
            'pecahan_100000' => 'nullable|numeric',
            'pecahan_75000' => 'nullable|numeric',
            'pecahan_50000' => 'nullable|numeric',
            'pecahan_20000' => 'nullable|numeric',
            'pecahan_10000' => 'nullable|numeric',
            'pecahan_5000' => 'nullable|numeric',
            'pecahan_2000' => 'nullable|numeric',
            'pecahan_1000' => 'nullable|numeric',
            'pecahan_lainnya' => 'nullable|numeric',
            'selisih_kas' => 'nullable|numeric',
            'selisih_bpm' => 'nullable|numeric',
            'keterangan_selisih' => 'nullable|string|max:255',
        ]);

        // Update
        $data->update($validated);

        return redirect()->route('spv.pengosongan_kas')
            ->with('success', 'Data berhasil diupdate.');
    }
}
