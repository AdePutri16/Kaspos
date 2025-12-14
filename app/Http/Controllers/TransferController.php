<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transfer;
use Illuminate\Support\Facades\Auth;

class TransferController extends Controller
{
    // Menampilkan daftar transfer user login
    public function index()
    {
        $user = Auth::user();
        $transfers = Transfer::where('user_id', $user->id)
            ->orderBy('tanggal_transfer', 'desc')
            ->get();

        return view('user.status', compact('transfers'));
    }

    // Menampilkan form input transfer
    public function create()
    {
        return view('user.transfer');
    }

    // Penyimpanan data transfer
    public function store(Request $request)
    {
        $request->validate([
            'nominal_transfer' => 'required|string|max:50',
            'tanggal_transfer' => 'required|date',
        ]);

        $user = Auth::user();
        $kantorCabang = $user->kantor_cabang ?? 'Tidak Diketahui';
        $cleanNominal = preg_replace('/[^0-9]/', '', $request->nominal_transfer);

        Transfer::create([
            'user_id' => $user->id,
            'nama_kcp' => $kantorCabang,
            'nominal_transfer' => $cleanNominal,
            'tanggal_transfer' => $request->tanggal_transfer,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('transfer.index')
            ->with('success', 'Transfer berhasil ditambahkan.');
    }
}
