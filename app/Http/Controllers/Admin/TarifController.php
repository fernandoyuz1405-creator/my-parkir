<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::latest()->paginate(10);
        return view('admin.tarif.index', compact('tarifs'));
    }
    public function create()
    {
        return view('admin.tarif.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);
        Tarif::create($request->only('jenis_kendaraan', 'tarif_per_jam'));
        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil ditambahkan.');
    }
    public function edit(Tarif $tarif)
    {
        return view('admin.tarif.edit', compact('tarif'));
    }
    public function update(Request $request, Tarif $tarif)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);
        $tarif->update($request->only('jenis_kendaraan', 'tarif_per_jam'));
        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diperbarui.');
    }
public function destroy(Tarif $tarif)
{
    try {
        $tarif->delete();
        return redirect()->route('admin.tarif.index')
            ->with('success', 'Tarif berhasil dihapus.');
    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->route('admin.tarif.index')
            ->with('error', 'Tarif masih terhubung dengan transaksi.');
    }
}
}