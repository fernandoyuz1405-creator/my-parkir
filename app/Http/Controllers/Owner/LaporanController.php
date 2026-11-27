<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar transaksi dengan status selesai (keluar) beserta relasinya
        $query = Transaksi::with(['kendaraan', 'area', 'user'])->where('status', 'keluar');
        // Filter berdasarkan rentang tanggal jika diinput oleh owner
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('waktu_keluar', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59'
            ]);
        }
        $transaksis = $query->latest('waktu_keluar')->paginate(15);
        // Hitung total pendapatan dari hasil query yang difilter
        $totalPendapatan = $query->sum('total_biaya');
        return view('owner.laporan.index', compact('transaksis', 'totalPendapatan'));
    }
}