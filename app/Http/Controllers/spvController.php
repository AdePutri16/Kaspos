<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Ampra; // pastikan import model Ampra

class SpvController extends Controller
{
    /**
     * ➤ DASHBOARD SPV
     */
    public function dashboard(Request $request)
    {
        $user = auth()->user();

        // Ambil daftar semua KCP unik dari tabel users
        $kcpList = User::where('hak_akses', 'KCP')
            ->orderBy('kantor_cabang')
            ->pluck('kantor_cabang');

        // Ambil tanggal dari query param, default hari ini
        $selectedDate = $request->query('tanggal') ?? date('Y-m-d');

        try {
            $selectedDate = date('Y-m-d', strtotime($selectedDate));
        } catch (\Exception $e) {
            $selectedDate = date('Y-m-d');
        }

        $kcpData = [];

        foreach ($kcpList as $kcp) {
            $transaksiKcp = Transaksi::whereDate('tanggal', $selectedDate)
                ->whereHas('user', function($q) use ($kcp) {
                    $q->where('kantor_cabang', $kcp)
                      ->where('hak_akses', 'KCP');
                })
                ->get();

            $dataPerKategori = [];
            $totalPemasukan = 0;
            $totalPengeluaran = 0;

            foreach ($transaksiKcp as $t) {
                if ($t->pemasukan > 0) {
                    $dataPerKategori[] = [
                        'kategori' => $t->kategori,
                        'jenis' => 'Pemasukan',
                        'jumlah' => $t->pemasukan,
                    ];
                    $totalPemasukan += $t->pemasukan;
                }

                if ($t->pengeluaran > 0) {
                    $dataPerKategori[] = [
                        'kategori' => $t->kategori,
                        'jenis' => 'Pengeluaran',
                        'jumlah' => $t->pengeluaran,
                    ];
                    $totalPengeluaran += $t->pengeluaran;
                }
            }

            $kcpData[$kcp] = [
                'transaksi' => $dataPerKategori,
                'pemasukan' => $totalPemasukan,
                'pengeluaran' => $totalPengeluaran,
            ];
        }

        return view('spv.dashboardspv', compact('user', 'kcpList', 'kcpData', 'selectedDate'));
    }

    /**
     * ➤ HALAMAN LIST SEMUA KCP
     */
    public function index()
    {
        $kantorCabang = User::select('kantor_cabang')
            ->where('hak_akses', 'KCP')
            ->distinct()
            ->orderBy('kantor_cabang')
            ->get();

        return view('spv.DataPerKCP', compact('kantorCabang'));
    }

    /**
     * ➤ HALAMAN DETAIL TRANSAKSI PER KCP
     */
    public function show($nama, Request $request)
    {
        $namaLower = strtolower($nama);
        $selectedDate = $request->query('tanggal') ?: Carbon::now()->format('Y-m-d');

        try {
            $selectedDate = Carbon::parse($selectedDate)->format('Y-m-d');
        } catch (\Exception $e) {
            $selectedDate = Carbon::now()->format('Y-m-d');
        }

        $rows = Transaksi::select(
                'kategori',
                DB::raw('SUM(pemasukan) as total_pemasukan'),
                DB::raw('SUM(pengeluaran) as total_pengeluaran')
            )
            ->whereDate('tanggal', $selectedDate)
            ->whereHas('user', function ($q) use ($namaLower) {
                $q->whereRaw('LOWER(kantor_cabang) = ?', [$namaLower])
                  ->where('hak_akses', 'KCP');
            })
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $dataKcpArray = [];
        $totalPemasukan = 0;
        $totalPengeluaran = 0;

        foreach ($rows as $r) {
            if ($r->total_pemasukan > 0) {
                $dataKcpArray[] = [
                    'kategori' => $r->kategori,
                    'jenis' => 'Pemasukan',
                    'jumlah' => $r->total_pemasukan,
                ];
                $totalPemasukan += $r->total_pemasukan;
            }
            if ($r->total_pengeluaran > 0) {
                $dataKcpArray[] = [
                    'kategori' => $r->kategori,
                    'jenis' => 'Pengeluaran',
                    'jumlah' => $r->total_pengeluaran,
                ];
                $totalPengeluaran += $r->total_pengeluaran;
            }
        }

        $userKcp = User::whereRaw('LOWER(kantor_cabang) = ?', [$namaLower])
                       ->where('hak_akses', 'KCP')
                       ->first();
        $namaKcp = $userKcp ? $userKcp->kantor_cabang : ucfirst($namaLower);

        return view('spv.data_detail_kcp', [
            'namaKcp' => $namaKcp,
            'dataKcp' => $dataKcpArray,
            'selectedDate' => $selectedDate,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
        ]);
    }

    /**
     * ➤ HALAMAN AMPRA PER KCP
     */
    public function ampraPerKCP($nama, Request $request)
    {
        $namaLower = strtolower($nama);
        $selectedDate = $request->query('tanggal') ?: Carbon::now()->format('Y-m-d');

        try {
            $selectedDate = Carbon::parse($selectedDate)->format('Y-m-d');
        } catch (\Exception $e) {
            $selectedDate = Carbon::now()->format('Y-m-d');
        }

        $items = Ampra::whereRaw('LOWER(kantor_cabang) = ?', [$namaLower])
                      ->whereDate('tanggal', $selectedDate)
                      ->get();

        $userKcp = User::whereRaw('LOWER(kantor_cabang) = ?', [$namaLower])
                       ->where('hak_akses', 'KCP')
                       ->first();
        $namaKcp = $userKcp ? $userKcp->kantor_cabang : ucfirst($namaLower);

        return view('spv.ampra_per_kcp', [
            'kantorCabang' => $namaKcp,
            'items' => $items,
            'tanggal' => $selectedDate,
        ]);
    }

    /**
     * ➤ UPDATE CODE & DEAL AMPRA
     */
    public function updateCodeDeal(Request $request, $id)
    {
        $ampra = Ampra::find($id);
        if ($ampra) {
            $ampra->code = $request->input('code');
            $ampra->deal = $request->input('deal');
            $ampra->save();
            return redirect()->back()->with('success', 'Data berhasil diupdate.');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }
}
