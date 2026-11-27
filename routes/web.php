
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\AreaParkirController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Petugas\TransaksiController;
use App\Http\Controllers\Owner\RekapController;

Route::get('/', function () {
    return redirect()->route('login');
    });
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
Route::resource('user', UserController::class);
Route::resource('tarif', TarifController::class);
Route::resource('area', AreaParkirController::class);
Route::resource('kendaraan', KendaraanController::class);
Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
    ->name('log.index');
    });
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
Route::get('/dashboard', [TransaksiController::class, 'dashboard'])
    ->name('dashboard');
Route::get('/transaksi', [TransaksiController::class, 'index'])
    ->name('transaksi.index');
Route::get('/transaksi/masuk', [TransaksiController::class, 'formMasuk'])
    ->name('transaksi.formMasuk');
Route::post('/transaksi/masuk', [TransaksiController::class, 'prosesMasuk'])
    ->name('transaksi.prosesMasuk');
Route::get('/transaksi/keluar/{id}', [TransaksiController::class, 'formKeluar'])
    ->name('transaksi.formKeluar');
Route::post('/transaksi/keluar/{id}', [TransaksiController::class, 'updateKeluar'])
    ->name('transaksi.updateKeluar');
Route::get('/struk/{id}', [TransaksiController::class, 'struk'])
    ->name('transaksi.struk');
    });
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {   
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Transaksi::with([
        'kendaraan', 'area', 'user'
    ])->where('status_masuk', 'keluar');
    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('waktu_keluar', '>=', $request->tanggal_mulai);
    }
    if ($request->filled('tanggal_selesai')) {
        $query->whereDate('waktu_keluar', '<=', $request->tanggal_selesai);
    }
    $totalPendapatan = (clone $query)->sum('biaya');
    $totalKendaraanKeluar = (clone $query)->count();
    $transaksisSelesai = (clone $query)
        ->latest('waktu_keluar')
        ->take(10)
        ->get();
    $kendaraanAktif = \App\Models\Transaksi::where(
        'status_masuk', 'masuk'
    )->count();
    $areas = \App\Models\AreaParkir::all();
    $logs = \App\Models\LogAktivitas::with('user')
        ->orderByDesc('waktu_aktivitas')
        ->take(10)
        ->get();
    $tanggalMulai = $request->tanggal_mulai;
    $tanggalSelesai = $request->tanggal_selesai;
    return view('owner.dashboard', compact(
        'totalPendapatan',
        'totalKendaraanKeluar',
        'kendaraanAktif',
        'areas',
        'transaksisSelesai',
        'logs',
        'tanggalMulai',
        'tanggalSelesai'
    ));
    })->name('dashboard');
        Route::get('/rekap', [RekapController::class, 'index'])
            ->name('rekap.index');
    });
