<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Transfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RekapitulasiController extends Controller
{
    // ==================================================
    // HALAMAN REKAPITULASI
    // ==================================================
    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today()->format('Y-m-d');

        // ============================
        // Transaksi
        // ============================
        $rekapTransaksi = Transaksi::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->orderBy('tanggal', 'asc')
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal,
                    'kategori' => $t->kategori ?? '-',
                    'jenis' => $t->jenis ?? '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => $t->jumlah ?? 0,
                    'pemasukan' => $t->pemasukan ?? 0,
                    'pengeluaran' => $t->pengeluaran ?? 0,
                    'tipe' => 'Transaksi'
                ];
            });

        // ============================
        // Transfer
        // ============================
        $rekapTransfer = Transfer::where('user_id', $userId)
            ->whereDate('tanggal_transfer', $today)
            ->orderBy('tanggal_transfer', 'asc')
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal_transfer,
                    'kategori' => 'Transfer',
                    'jenis' => '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => null,
                    'pemasukan' => 0,
                    'pengeluaran' => $t->nominal_transfer ?? 0,
                    'tipe' => 'Transfer'
                ];
            });

        // ============================
        // Items / Ampra
        // ============================
        $rekapItems = DB::table('items')
            ->where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->orderBy('tanggal', 'asc')
            ->get()
            ->map(function($item){
                return (object)[
                    'tanggal' => $item->tanggal,
                    'kategori' => $item->name ?? '-',
                    'jenis' => '-',
                    'keterangan' => '-',
                    'jumlah' => $item->quantity ?? 0,
                    'pemasukan' => $item->subtotal ?? 0,
                    'pengeluaran' => 0,
                    'tipe' => 'Ampra'
                ];
            });

        // ============================
        // Gabungkan semua
        // ============================
        $rekap = $rekapTransaksi
            ->concat($rekapTransfer)
            ->concat($rekapItems)
            ->sortBy('tanggal')
            ->values();

        return view('user.rekapitulasi', compact('rekap'));
    }

    // ==================================================
    // FILTER BULAN (AJAX)
    // ==================================================
    public function filterBulan(Request $request)
    {
        $userId = Auth::id();
        $tahun = $request->tahun;
        $bulan = $request->bulan;

        $bulanIndex = array_search($bulan, [
            "Januari","Februari","Maret","April","Mei","Juni",
            "Juli","Agustus","September","Oktober","November","Desember"
        ]) + 1;

        $rekapTransaksi = Transaksi::where('user_id', $userId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulanIndex)
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal,
                    'kategori' => $t->kategori ?? '-',
                    'jenis' => $t->jenis ?? '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => $t->jumlah ?? 0,
                    'pemasukan' => $t->pemasukan ?? 0,
                    'pengeluaran' => $t->pengeluaran ?? 0,
                    'tipe' => 'Transaksi'
                ];
            });

        $rekapTransfer = Transfer::where('user_id', $userId)
            ->whereYear('tanggal_transfer', $tahun)
            ->whereMonth('tanggal_transfer', $bulanIndex)
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal_transfer,
                    'kategori' => 'Transfer',
                    'jenis' => '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => null,
                    'pemasukan' => 0,
                    'pengeluaran' => $t->nominal_transfer ?? 0,
                    'tipe' => 'Transfer'
                ];
            });

        $rekapItems = DB::table('items')
            ->where('user_id', $userId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulanIndex)
            ->get()
            ->map(function($item){
                return (object)[
                    'tanggal' => $item->tanggal,
                    'kategori' => $item->name ?? '-',
                    'jenis' => '-',
                    'keterangan' => '-',
                    'jumlah' => $item->quantity ?? 0,
                    'pemasukan' => $item->subtotal ?? 0,
                    'pengeluaran' => 0,
                    'tipe' => 'Ampra'
                ];
            });

        return response()->json(
            $rekapTransaksi
                ->concat($rekapTransfer)
                ->concat($rekapItems)
                ->sortBy('tanggal')
                ->values()
        );
    }

    // ==================================================
    // FILTER TANGGAL (AJAX)
    // ==================================================
    public function filterTanggal(Request $request)
    {
        $userId = Auth::id();
        $awal = $request->tanggalAwal;
        $akhir = $request->tanggalAkhir;

        $rekapTransaksi = Transaksi::where('user_id', $userId)
            ->whereBetween('tanggal', [$awal, $akhir])
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal,
                    'kategori' => $t->kategori ?? '-',
                    'jenis' => $t->jenis ?? '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => $t->jumlah ?? 0,
                    'pemasukan' => $t->pemasukan ?? 0,
                    'pengeluaran' => $t->pengeluaran ?? 0,
                    'tipe' => 'Transaksi'
                ];
            });

        $rekapTransfer = Transfer::where('user_id', $userId)
            ->whereBetween('tanggal_transfer', [$awal, $akhir])
            ->get()
            ->map(function($t){
                return (object)[
                    'tanggal' => $t->tanggal_transfer,
                    'kategori' => 'Transfer',
                    'jenis' => '-',
                    'keterangan' => $t->keterangan ?? '-',
                    'jumlah' => null,
                    'pemasukan' => 0,
                    'pengeluaran' => $t->nominal_transfer ?? 0,
                    'tipe' => 'Transfer'
                ];
            });

        $rekapItems = DB::table('items')
            ->where('user_id', $userId)
            ->whereBetween('tanggal', [$awal, $akhir])
            ->get()
            ->map(function($item){
                return (object)[
                    'tanggal' => $item->tanggal,
                    'kategori' => $item->name ?? '-',
                    'jenis' => '-',
                    'keterangan' => '-',
                    'jumlah' => $item->quantity ?? 0,
                    'pemasukan' => $item->subtotal ?? 0,
                    'pengeluaran' => 0,
                    'tipe' => 'Ampra'
                ];
            });

        return response()->json(
            $rekapTransaksi
                ->concat($rekapTransfer)
                ->concat($rekapItems)
                ->sortBy('tanggal')
                ->values()
        );
    }
}
