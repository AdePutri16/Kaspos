<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AmpraController extends Controller
{
    // ==========================
    // HALAMAN AMPRA PER KCP
    // ==========================
    public function ampraPerKCP(Request $request)
    {
        $spv = auth()->user();
        if (!$spv) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu!');
        }

        // Ambil tanggal dari request atau default hari ini
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $tanggal = Carbon::parse($tanggal)->format('Y-m-d');

        // Query items per user + KCP
        $items = DB::table('items')
            ->join('users', 'items.user_id', '=', 'users.id')
            ->select(
                DB::raw('MIN(items.id) as id'),
                'items.tanggal',
                'users.nama_lengkap',
                'users.kantor_cabang as nama_kcp',

                DB::raw('SUM(CASE WHEN items.price = 10000 AND items.name LIKE "%Materai%" THEN items.quantity ELSE 0 END) as materai10000'),
                DB::raw('SUM(CASE WHEN items.price = 5000 AND items.name LIKE "%Materai%" THEN items.quantity ELSE 0 END) as materai5000'),

                DB::raw('SUM(CASE WHEN items.price = 5000 AND items.name LIKE "%Perangko%" THEN items.quantity ELSE 0 END) as perangko5000'),
                DB::raw('SUM(CASE WHEN items.price = 3000 AND items.name LIKE "%Perangko%" THEN items.quantity ELSE 0 END) as perangko3000'),

                DB::raw('SUM(CASE WHEN items.price = 5000 AND items.name LIKE "%Sampul%" THEN items.quantity ELSE 0 END) as sampul5000'),
                DB::raw('SUM(CASE WHEN items.price = 3000 AND items.name LIKE "%Sampul%" THEN items.quantity ELSE 0 END) as sampul3000'),
                DB::raw('SUM(CASE WHEN items.price = 2000 AND items.name LIKE "%Sampul%" THEN items.quantity ELSE 0 END) as sampul2000'),

                DB::raw('SUM(CASE WHEN items.price = 600 AND items.name LIKE "%Kartu Pos%" THEN items.quantity ELSE 0 END) as kartuPos600'),

                DB::raw('SUM(items.subtotal) as subtotal'),
                DB::raw('MAX(items.code) as code'),
                DB::raw('MAX(items.deal) as deal')
            )
            ->whereDate('items.tanggal', $tanggal)
            ->groupBy(
                'items.tanggal',
                'users.nama_lengkap',
                'users.kantor_cabang'
            )
            ->get();

        return view('spv.ampra_per_kcp', [
            'items' => $items,
            'tanggal' => $tanggal
        ]);
    }

    // ==========================
    // UPDATE CODE & DEAL BY ID
    // ==========================
    public function updateCodeDeal(Request $request, $id)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'deal' => 'nullable|string|max:255',
        ]);

        DB::table('items')
            ->where('id', $id)
            ->update([
                'code' => $validated['code'],
                'deal' => $validated['deal'],
                'updated_at' => now()
            ]);

        return back()->with('success', 'Code & Deal berhasil diperbarui!');
    }
}
