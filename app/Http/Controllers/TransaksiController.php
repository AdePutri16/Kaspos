<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * ================================
     * HALAMAN TRANSAKSI USER
     * ================================
     */
    public function index()
{
    $kategori = Kategori::all();
    $userId = Auth::id();
    $tanggalHariIni = now()->toDateString();

    // Semua transaksi user hari ini
    $transaksiHariIni = Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', $tanggalHariIni)
        ->orderBy('id', 'desc')
        ->get();

    // Cek apakah form dikunci (pending/waiting)
    $sudahTransaksi = $transaksiHariIni->contains(fn($t) => in_array($t->request, ['pending', 'waiting']));

    // Kas sampai sebelum hari ini
    $kasKemarin = Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', '<', $tanggalHariIni)
        ->sum(DB::raw('pemasukan - pengeluaran'));

    // Kas hari ini = kas kemarin + transaksi hari ini
    $kasHariIni = $kasKemarin + $transaksiHariIni->sum('pemasukan') - $transaksiHariIni->sum('pengeluaran');

    return view('user.transaksi', compact(
        'kategori', 'sudahTransaksi', 'kasKemarin', 'kasHariIni', 'transaksiHariIni'
    ));
}

    /**
     * ================================
     * SIMPAN MULTI TRANSAKSI
     * ================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'  => 'required|date',
            'kategori' => 'required|array|min:1',
        ]);

        $userId = Auth::id();

        // Cek transaksi pending/waiting
        $cekSudahInput = Transaksi::where('user_id', $userId)
            ->whereDate('tanggal', $request->tanggal)
            ->whereIn('request', ['pending', 'waiting'])
            ->exists();

        if ($cekSudahInput) {
            return back()->with('error', 'Anda masih memiliki transaksi yang belum disetujui SPV.');
        }

        // Simpan transaksi
        foreach ($request->kategori as $i => $kategori) {
            $masuk  = intval(preg_replace('/[^0-9]/', '', $request->pemasukan[$i] ?? 0));
            $keluar = intval(preg_replace('/[^0-9]/', '', $request->pengeluaran[$i] ?? 0));

            if (!$kategori || ($masuk == 0 && $keluar == 0)) continue;

            Transaksi::create([
                'user_id'     => $userId,
                'tanggal'     => $request->tanggal,
                'kategori'    => $kategori,
                'jenis'       => $request->jenis[$i] ?? '',
                'keterangan'  => $request->keterangan[$i] ?? '',
                'pemasukan'   => $masuk,
                'pengeluaran' => $keluar,
                'request'     => 'pending'
            ]);
        }

        return back()->with('success', 'Transaksi disimpan! Silahkan ajukan ke SPV.');
    }
    
public function getKas(Request $request)
{
    $tanggal = $request->query('tanggal');
    $userId = auth()->id();

    // Kas sisa kemarin
    $kasKemarin = \App\Models\Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', '<', $tanggal)
        ->sum('pemasukan') - \App\Models\Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', '<', $tanggal)
        ->sum('pengeluaran');

    // Cek apakah sudah transaksi hari ini
    $transaksiHariIni = \App\Models\Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', $tanggal)
        ->get();

    $sudahTransaksi = $transaksiHariIni->isNotEmpty();

    // Kas hari ini awal
    if ($sudahTransaksi) {
        $kasHariIni = $kasKemarin + $transaksiHariIni->sum('pemasukan') - $transaksiHariIni->sum('pengeluaran');
    } else {
        $kasHariIni = 0; // belum ada transaksi hari ini
    }

    return response()->json([
        'kasKemarin' => $kasKemarin,
        'kasHariIni' => $kasHariIni,
        'sudahTransaksi' => $sudahTransaksi,
    ]);
}

    /**
     * ================================
     * AJUKAN PERSETUJUAN KE SPV
     * ================================
     */
    public function requestIzin()
{
    $userId = Auth::id();
    $tanggal = now()->toDateString();

    // Cek apakah sudah pernah request
    $sudahWaiting = Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', $tanggal)
        ->where('request', 'waiting')
        ->exists();

    if ($sudahWaiting) {
        return back()->with('error', 'Anda sudah mengajukan persetujuan. Tunggu SPV.');
    }

    // Cek pending
    $cekPending = Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', $tanggal)
        ->where('request', 'pending')
        ->exists();

    if (!$cekPending) {
        return back()->with('error', 'Tidak ada transaksi pending.');
    }

    // 🔥 Ubah SEMUA transaksi pending hari ini jadi waiting
    Transaksi::where('user_id', $userId)
        ->whereDate('tanggal', $tanggal)
        ->where('request', 'pending')
        ->update(['request' => 'waiting']);

    return back()->with('success', 'Transaksi berhasil diajukan ke SPV.');
}

    /**
     * ================================
     * BUKA FORM (UNTUK EDIT)
     * ================================
     */
    public function bukaForm(Request $request)
    {
        $request->validate(['tanggal' => 'required|date']);
        $userId = Auth::id();

        Transaksi::where('user_id', $userId)
            ->whereDate('tanggal', $request->tanggal)
            ->update(['request' => 'pending']);

        return back()->with('success', 'Form dibuka kembali.');
    }

    /**
     * ================================
     * SPV: APPROVE / REJECT
     * ================================
     */
    public function approveBySpv($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['request' => 'approved']);

        return back()->with('success', 'Transaksi disetujui.');
    }

    public function rejectBySpv($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['request' => 'rejected']);

        return back()->with('error', 'Transaksi ditolak.');
    }
}
