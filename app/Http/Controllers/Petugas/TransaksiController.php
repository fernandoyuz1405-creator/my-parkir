<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function dashboard()
{
    $kendaraanParkir = Transaksi::where('status_masuk', 'masuk')->count();
    $transaksiHariIni = Transaksi::whereDate('waktu_masuk', today())
        ->where('status_masuk', 'masuk')
        ->count();
    $areas = AreaParkir::all();
    $transaksisAktif = Transaksi::with(['kendaraan', 'area'])
        ->where('status_masuk', 'masuk')
        ->latest('waktu_masuk')
        ->take(5)
        ->get();
    return view('petugas.dashboard', compact(
        'kendaraanParkir',
        'transaksiHariIni',
        'areas',
        'transaksisAktif'
    ));
}

   public function index()
{
$transaksiAktif = Transaksi::with(['kendaraan', 'area', 'petugas', 'tarif'])        ->where('status_masuk', 'masuk')
        ->latest('waktu_masuk')
        ->paginate(10);
    return view('petugas.transaksi.index', compact('transaksiAktif'));
}
    /**
     * Menampilkan form kendaraan masuk.
     */
    public function formMasuk()
    {
        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::whereRaw('terisi < kapasitas')->get();
        $tarifs = Tarif::all();
        return view('petugas.transaksi.masuk', compact('kendaraans', 'areas', 'tarifs'));
    }
    /**
     * Menyimpan transaksi kendaraan masuk.
     */
   public function prosesMasuk(Request $request)
{
    $request->validate([
        'id_kendaraan' => 'required|exists:tb_kendaraan,id_kendaraan',
        'id_area' => 'required|exists:tb_area_parkir,id_area',
        'id_tarif' => 'required|exists:tb_tarif,id_tarif',
    ]);
    $sudahParkir = Transaksi::where('id_kendaraan', $request->id_kendaraan)
        ->where('status_masuk', 'masuk')
        ->exists();
    if ($sudahParkir) {
        return back()->withErrors([
            'id_kendaraan' => 'Kendaraan ini masih berada di area parkir!'
        ]);
    }
    $area = AreaParkir::findOrFail($request->id_area);

    if ($area->terisi >= $area->kapasitas) {
        return back()->withErrors([
            'id_area' => 'Area parkir sudah penuh!'
        ]);
    }
    $kendaraan = Kendaraan::findOrFail($request->id_kendaraan);
    Transaksi::create([
        'id_kendaraan' => $request->id_kendaraan,
        'id_area' => $request->id_area,
        'id_user' => auth()->id(),
        'id_tarif' => $request->id_tarif,
        'waktu_masuk' => now(),
        'status_masuk' => 'masuk',
    ]);
    $area->increment('terisi');
    LogAktivitas::create([
        'id_user' => auth()->id(),
        'aktivitas' => 'Mencatat kendaraan masuk dengan plat nomor: ' . $kendaraan->plat_nomor,
        'waktu_aktivitas' => now(),
    ]);
    return redirect()->route('petugas.transaksi.index')
        ->with('success', 'Kendaraan masuk berhasil dicatat.');
}
    /**
     * Menampilkan form kendaraan keluar & hitung biaya.
     */
    public function formKeluar($id)
{
    $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif'])
        ->findOrFail($id);
    if ($transaksi->status_masuk === 'keluar') {
        return redirect()->route('petugas.transaksi.index')
            ->with('error', 'Kendaraan sudah keluar.');
    }
    $waktuMasuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
    $durasiJam = max(1, ceil(
        $waktuMasuk->diffInMinutes(now()) / 60
    ));
    $tarifPerJam = $transaksi->tarif->tarif_per_jam ?? 0;
    $biaya = $durasiJam * $tarifPerJam;
    return view('petugas.transaksi.keluar', compact(
        'transaksi',
        'durasiJam',
        'biaya'
    ));
}
    /**
     * Memproses kendaraan keluar dan menghitung biaya parkir.
     */
    
public function updateKeluar(Request $request, $id)
{
    $transaksi = Transaksi::with(['tarif', 'area'])
        ->findOrFail($id);

    if ($transaksi->status_masuk === 'keluar') {
        return redirect()->route('petugas.transaksi.index')
            ->with('error', 'Kendaraan sudah keluar sebelumnya.');
    }

    // Waktu keluar dibuat 1 jam setelah waktu masuk
    $waktuMasuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
    $waktuKeluar = $waktuMasuk->copy()->addHour();

    // Durasi parkir
    $durasiJam = 1;

    // Menghitung biaya parkir
    $tarifPerJam = $transaksi->tarif->tarif_per_jam ?? 0;
    $biaya = $durasiJam * $tarifPerJam;

    // Update transaksi
    $transaksi->update([
        'waktu_keluar' => $waktuKeluar,
        'durasi_jam' => $durasiJam,
        'biaya' => $biaya,
        'status_masuk' => 'keluar',
    ]);

    // Mengurangi kapasitas area parkir
    if ($transaksi->area) {
        AreaParkir::where('id_area', $transaksi->id_area)
            ->where('terisi', '>', 0)
            ->decrement('terisi');
    }

    // Mencatat aktivitas
    LogAktivitas::create([
        'id_user' => auth()->id(),
        'aktivitas' => 'Memproses kendaraan keluar. Biaya: Rp ' .
            number_format($biaya, 0, ',', '.'),
        'waktu_aktivitas' => now(),
    ]);

    return redirect()->route(
        'petugas.transaksi.struk',
        $transaksi->id_parkir
    )->with('success', 'Kendaraan berhasil keluar.');
}

    /**
     * Menampilkan halaman/struk bukti pembayaran transaksi parkir.
     */
    public function struk($id)
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'user', 'tarif'])->findOrFail($id);
        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}