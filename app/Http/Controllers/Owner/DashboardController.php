<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use App\Models\AreaParkir;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal opsional untuk laporan pendapatan
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $queryTransaksi = Transaksi::where('status', 'keluar');
        if ($tanggalMulai && $tanggalSelesai) {
            $queryTransaksi->whereBetween('waktu_keluar', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
        }
        // Statistik Utama
        $totalPendapatan = (clone $queryTransaksi)->sum('biaya');
        $totalKendaraanKeluar = (clone $queryTransaksi)->count();
        $kendaraanAktif = Transaksi::where('status', 'masuk')->count();
        // Data area parkir untuk memantau okupansi
        $areas = AreaParkir::all();
        // Riwayat log aktivitas petugas/sistem terbaru
        $logs = LogAktivitas::with('user')->latest('waktu_aktivitas')->take(10)->get();
        // Transaksi selesai terbaru untuk laporan cepat
        $transaksisSelesai = (clone $queryTransaksi)->with(['kendaraan', 'area', 'user', 'tarif'])
            ->latest('waktu_keluar')
            ->take(10)
            ->get();
        return view('owner.dashboard', compact(
            'totalPendapatan', 
            'totalKendaraanKeluar', 
            'kendaraanAktif', 
            'areas', 
            'logs', 
            'transaksisSelesai',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}