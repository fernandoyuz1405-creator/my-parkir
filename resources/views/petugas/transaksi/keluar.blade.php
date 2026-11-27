@extends('layouts.app')
@section('content')
<h3>Kendaraan Keluar</h3>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered w-50">
            <tr>
                <th>Plat Nomor</th>
                <td>{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</td>
            </tr>
            <tr>
                <th>Waktu Masuk</th>
                <td>
                    {{ \Carbon\Carbon::parse($transaksi->waktu_masuk)->format('d-m-Y H:i') }}
                </td>
            </tr>
            <tr>
                <th>Area Parkir</th>
                <td>{{ $transaksi->area->nama_area ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tarif Per Jam</th>
                <td>
                    Rp{{ number_format($transaksi->tarif->tarif_per_jam ?? 0, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <th>Durasi</th>
                <td>{{ $durasiJam }} jam</td>
            </tr>
            <tr>
                <th>Total Biaya</th>
                <td>
                    <strong>
                        Rp{{ number_format($biaya, 0, ',', '.') }}
                    </strong>
                </td>
            </tr>
        </table>
        <form method="POST"
              action="{{ route('petugas.transaksi.updateKeluar', ['id' => $transaksi->id_parkir]) }}">
            @csrf
            <button type="submit" class="btn btn-success">
                Konfirmasi & Cetak Struk
            </button>
            <a href="{{ route('petugas.transaksi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection