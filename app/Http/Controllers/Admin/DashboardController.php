<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\Tarif;
use App\Models\LogAktivitas;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::count();
        $totalArea = AreaParkir::count();
        $totalKendaraan = Kendaraan::count();
        $totalTarif = Tarif::count();
        $logs = LogAktivitas::with('user')
            ->orderByDesc('waktu_aktivitas')
            ->take(10)
            ->get();
        return view('admin.dashboard', compact(
            'totalUser',
            'totalArea',
            'totalKendaraan',
            'totalTarif',
            'logs'
        ));
    }
}