<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $items = [
            ['id' => 1, 'name' => 'Materai Rp 10.000', 'price' => 10000],
            ['id' => 2, 'name' => 'Materai Rp 5.000', 'price' => 5000],
            ['id' => 3, 'name' => 'Perangko Rp 5.000', 'price' => 5000],
            ['id' => 4, 'name' => 'Perangko Rp 3.000', 'price' => 3000],
            ['id' => 5, 'name' => 'Sampul Rp 2.000', 'price' => 2000],
            ['id' => 6, 'name' => 'Sampul Rp 3.000', 'price' => 3000],
            ['id' => 7, 'name' => 'Kartu Pos Rp 600', 'price' => 600],
        ];

        return view('user.ampra', compact('items', 'tanggal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'quantity' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $tanggal = $request->tanggal;
        $userId = $request->user_id;

        foreach ($request->quantity as $key => $qty) {
            if ($qty > 0) {
                DB::table('items')->insert([
                    'name' => $request->name[$key],
                    'price' => $request->price[$key],
                    'quantity' => $qty,
                    'subtotal' => $request->price[$key] * $qty,
                    'tanggal' => $tanggal,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Data berhasil disimpan ke database!');
    }
}
