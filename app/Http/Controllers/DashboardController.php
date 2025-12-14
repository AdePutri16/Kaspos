<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil user dari session
        $user = session('user');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Ambil tanggal dari input, default hari ini
        $selectedDate = $request->query('tanggal', date('Y-m-d'));

        // =============================
        // Transaksi
        // =============================
        $rekapTransaksi = Transaksi::where('user_id', $user->id)
            ->whereDate('tanggal', $selectedDate)
            ->get(['pemasukan', 'pengeluaran']);

        // =============================
        // Transfer disetujui (pengeluaran)
        // =============================
        $rekapTransfer = Transfer::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_transfer', $selectedDate)
            ->get(['nominal_transfer']);

        // =============================
        // Ampra / Items (pemasukan)
        // =============================
        $rekapAmpra = DB::table('items')
            ->where('user_id', $user->id)
            ->whereDate('tanggal', $selectedDate)
            ->get(['subtotal']); // subtotal dianggap pemasukan

        // =============================
        // Hitung total
        // =============================
        $totalPemasukan = $rekapTransaksi->sum('pemasukan') + $rekapAmpra->sum('subtotal');
        $totalPengeluaran = $rekapTransaksi->sum('pengeluaran') + $rekapTransfer->sum('nominal_transfer');

        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Kirim ke view
        return view('user.dashboard', compact(
            'user',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'selectedDate'
        ));
    }
}
