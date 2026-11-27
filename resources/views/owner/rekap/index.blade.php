
@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h3 class="mb-4">Rekap Transaksi</h3>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="date"
                   name="dari"
                   value="{{ request('dari') }}"
                   class="form-control">
        </div>
        <div class="col-auto">
            <input type="date"
                   name="sampai"
                   value="{{ request('sampai') }}"
                   class="form-control">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>
    <div class="alert alert-info">
        Total Pendapatan:
        <strong>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Area</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td>{{ $t->kendaraan->plat_nomor ?? '-' }}</td>
                    <td>{{ $t->area->nama_area ?? '-' }}</td>
                    <td>
                        {{ $t->waktu_masuk
                            ? \Carbon\Carbon::parse($t->waktu_masuk)->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                    <td>
                        {{ $t->waktu_keluar
                            ? \Carbon\Carbon::parse($t->waktu_keluar)->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                    <td>{{ $t->durasi_jam ?? 0 }} jam</td>
                    <td>
                        Rp{{ number_format($t->biaya ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $transaksis->links() }}
</div>
@endsection
