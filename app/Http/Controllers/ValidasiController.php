<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class ValidasiController extends Controller
{
    /**
     * HALAMAN VERIFIKASI SPV
     */
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        // Transfer
        $transfers = Transfer::whereDate('tanggal_transfer', $tanggal)
            ->orderBy('id', 'desc')
            ->get();

        // Ambil list KCP
        $kcpList = User::where('hak_akses', 'KCP')
            ->pluck('kantor_cabang')
            ->unique();

        $kcpData = [];

        foreach ($kcpList as $kcp) {
            $transaksiHariIni = Transaksi::whereHas('user', function($q) use ($kcp) {
                    $q->where('hak_akses', 'KCP')
                      ->where('kantor_cabang', $kcp);
                })
                ->whereDate('tanggal', $tanggal)
                ->where('request', 'waiting')
                ->get();

            foreach ($transaksiHariIni as $t) {
                $kcpData[$kcp][] = [
                    'id'      => $t->id,
                    'request' => $t->request ?? '-',
                ];
            }
        }

        return view('spv.verifikasi', compact('transfers', 'kcpData', 'tanggal'));
    }

    /**
     * VALIDASI TRANSFER
     */
    public function setuju($id)
    {
        $transfer = Transfer::findOrFail($id);

        if ($transfer->status === 'disetujui') {
            return back()->with('error', 'Transfer sudah disetujui sebelumnya.');
        }

        $transfer->update(['status' => 'disetujui']);
        return back()->with('success', 'Transfer berhasil disetujui!');
    }

    public function tolak($id)
    {
        $transfer = Transfer::findOrFail($id);
        $transfer->update(['status' => 'ditolak']);
        return back()->with('error', 'Transfer berhasil ditolak!');
    }

    /**
     * VALIDASI TRANSAKSI
     */
    public function setujuTransaksi($id)
{
    $transaksi = Transaksi::findOrFail($id);

    Transaksi::where('user_id', $transaksi->user_id)
        ->whereDate('tanggal', $transaksi->tanggal)
        ->where('request', 'waiting')
        ->update(['request' => 'approved']);

    return back()->with('success','Semua transaksi hari ini telah disetujui!');
}


    /**
     * SPV MENYETUJUI SEMUA TRANSAKSI PADA USER & TANGGAL TERTENTU
     */
    public function approveSemua(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tanggal' => 'required|date',
        ]);

        Transaksi::where('user_id', $request->user_id)
            ->whereDate('tanggal', $request->tanggal)
            ->where('request', 'waiting')
            ->update(['request' => 'approved']);

        return back()->with('success', 'Semua transaksi KCP untuk tanggal ini berhasil disetujui!');
    }
}
