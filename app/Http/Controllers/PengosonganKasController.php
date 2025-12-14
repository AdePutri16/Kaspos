<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengosonganKas;
use Illuminate\Support\Facades\Auth;

class PengosonganKasController extends Controller
{
    public function create()
    {
        return view('user.pengosongan_kas');
    }

    private function cleanNumber($value)
    {
        return intval(str_replace('.', '', $value));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Bersihkan angka
        $kas_hari_ini   = $this->cleanNumber($data['kas_hari_ini'] ?? 0);
        $kas_setor      = $this->cleanNumber($data['kas_setor'] ?? 0);
        $panjar_bpm     = $this->cleanNumber($data['panjar_bpm'] ?? 0);
        $total_bpm      = $this->cleanNumber($data['total_bpm'] ?? 0);
        $selisih_kas    = $this->cleanNumber($data['selisih_kas'] ?? 0);
        $selisih_bpm    = $this->cleanNumber($data['selisih_bpm'] ?? 0);
        $keterangan     = trim($data['keterangan_selisih'] ?? '');

        // VALIDASI SELISIH
        if (($selisih_kas !== 0 || $selisih_bpm !== 0) && empty($keterangan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ada selisih! Harap isi Keterangan Selisih terlebih dahulu.');
        }

        PengosonganKas::create([
            'user_id'             => Auth::id(),
            'kas_hari_ini'        => $kas_hari_ini,
            'kas_setor'           => $kas_setor,
            'panjar_bpm'          => $panjar_bpm,
            'amprah_hari_ini'     => $this->cleanNumber($data['amprah_hari_ini'] ?? 0),
            'total_bpm'           => $total_bpm,
            'total_pecahan'       => $this->cleanNumber($data['total_pecahan'] ?? 0),
            'selisih_kas'         => $selisih_kas,
            'selisih_bpm'         => $selisih_bpm,
            'keterangan_selisih'  => $keterangan,
            'pecahan_100000'      => $this->cleanNumber($data['pecahan_100000'] ?? 0),
            'pecahan_75000'       => $this->cleanNumber($data['pecahan_75000'] ?? 0),
            'pecahan_50000'       => $this->cleanNumber($data['pecahan_50000'] ?? 0),
            'pecahan_20000'       => $this->cleanNumber($data['pecahan_20000'] ?? 0),
            'pecahan_10000'       => $this->cleanNumber($data['pecahan_10000'] ?? 0),
            'pecahan_5000'        => $this->cleanNumber($data['pecahan_5000'] ?? 0),
            'pecahan_2000'        => $this->cleanNumber($data['pecahan_2000'] ?? 0),
            'pecahan_1000'        => $this->cleanNumber($data['pecahan_1000'] ?? 0),
            'pecahan_lainnya'     => $this->cleanNumber($data['pecahan_lainnya'] ?? 0),
        ]);

        return redirect()->back()->with('success', 'Data Pengosongan Kas berhasil disimpan!');
    }
}
