@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
        <div>
            <h3>Dashboard Owner</h3>
            <p class="text-muted mb-0">Selamat datang <strong>{{ auth()->user()->nama_lengkap ?? 'Owner' }}</strong>. Pantau laporan pendapatan dan aktivitas parkir secara real-time.</p>
        </div>
        <div>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
        </div>
    </div>
    <!-- Filter Laporan Berdasarkan Tanggal -->
    <div class="card shadow-sm mb-4">
        <div class="card-body bg-light">
            <form action="{{ route('owner.dashboard') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="tanggal_mulai" class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="{{ $tanggalMulai ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_selesai" class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="{{ $tanggalSelesai ?? '' }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white p-3 shadow-sm">
                <h6 class="text-uppercase mb-2">Total Pendapatan</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <small class="mt-2">Berdasarkan kendaraan keluar terpilih</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3 shadow-sm">
                <h6 class="text-uppercase mb-2">Kendaraan Selesai Parkir</h6>
                <h3 class="fw-bold mb-0">{{ $totalKendaraanKeluar }} Unit</h3>
                <small class="mt-2">Total transaksi sukses</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark p-3 shadow-sm">
                <h6 class="text-uppercase mb-2">Kendaraan Sedang Parkir</h6>
                <h3 class="fw-bold mb-0">{{ $kendaraanAktif }} Unit</h3>
                <small class="mt-2">Aktif di dalam area saat ini</small>
            </div>
        </div>
    </div>
    <!-- Kapasitas Area Parkir -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Monitoring Kapasitas Area Parkir</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($areas as $area)
                <div class="col-md-4">
                    <div class="border p-3 rounded bg-light">
                        <h6 class="fw-bold mb-1">{{ $area->nama_area }}</h6>
                        <p class="mb-2 text-muted small">Terisi: <strong>{{ $area->terisi }}</strong> dari <strong>{{ $area->kapasitas }}</strong> Slot</p>
                        <div class="progress" style="height: 8px;">
                            @php
                                $persen = $area->kapasitas > 0 ? ($area->terisi / $area->kapasitas) * 100 : 0;
                                $bgClass = $persen >= 90 ? 'bg-danger' : ($persen >= 70 ? 'bg-warning' : 'bg-success');
                            @endphp
                            <div class="progress-bar {{ $bgClass }}" role="progressbar" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Tabel Transaksi Selesai Terbaru -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Transaksi Parkir Terbaru</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Plat Nomor</th>
                            <th>Area</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Biaya</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksisSelesai as $i => $t)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $t->kendaraan->plat_nomor ?? '-' }}</strong></td>
                            <td>{{ $t->area->nama_area ?? '-' }}</td>
                            <td>{{ $t->waktu_masuk }}</td>
                            <td>{{ $t->waktu_keluar }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($t->biaya, 0, ',', '.') }}</td>
                            <td>{{ $t->user->nama_lengkap ?? $t->user->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Belum ada data transaksi keluar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Log Aktivitas Sistem -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Log Aktivitas Sistem</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td><small class="text-muted">{{ $log->waktu_aktivitas }}</small></td>
                            <td><strong>{{ $log->user->nama_lengkap ?? $log->user->name ?? 'Sistem' }}</strong></td>
                            <td>{{ $log->aktivitas }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-3">Belum ada catatan aktivitas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection