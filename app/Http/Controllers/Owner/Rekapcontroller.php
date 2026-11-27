<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['kendaraan', 'area'])
            ->where('status_masuk', 'keluar');
        if ($request->filled('dari')) {
            $query->whereDate('waktu_keluar', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('waktu_keluar', '<=', $request->sampai);
        }
        $totalPendapatan = (clone $query)->sum('biaya');
        $transaksis = $query
            ->latest('waktu_keluar')
            ->paginate(10);

        return view('owner.rekap.index', compact(
            'transaksis',
            'totalPendapatan'
        ));
    }
}