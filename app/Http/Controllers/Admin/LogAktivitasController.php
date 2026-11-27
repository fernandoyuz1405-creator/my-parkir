<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    public function index()
    {
        // Menggunakan eager loading (with('user')) agar query efisien dan tidak terjadi N+1 query
        $logs = LogAktivitas::with('user')
        ->orderByDesc('waktu_aktivitas')
        ->get();
        return view('admin.log.index', compact('logs'));
    }
}