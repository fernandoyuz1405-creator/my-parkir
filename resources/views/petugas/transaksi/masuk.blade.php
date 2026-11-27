@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Catat Kendaraan Masuk</h3>
    <form action="{{ route('petugas.transaksi.prosesMasuk') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kendaraan</label>
            <select name="id_kendaraan" id="id_kendaraan" class="form-select" required>
                <option value="">Pilih Kendaraan</option>
                    @foreach($kendaraans as $kendaraan)
                <option value="{{ $kendaraan->id_kendaraan }}"
                data-jenis="{{ strtolower($kendaraan->jenis_kendaraan) }}">
                {{ $kendaraan->plat_nomor }} - {{ $kendaraan->jenis_kendaraan }}
                </option>
                    @endforeach
                </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tarif</label>
            <select name="id_tarif" id="id_tarif" class="form-select" required>
    <option value="">Pilih Tarif</option>
    @foreach($tarifs as $tarif)
        <option value="{{ $tarif->id_tarif }}"
            data-jenis="{{ strtolower($tarif->jenis_kendaraan) }}">
            {{ $tarif->jenis_kendaraan }} - Rp{{ number_format($tarif->tarif_per_jam ?? 0, 0, ',', '.') }}/jam
        </option>
    @endforeach
</select>
        </div>
        <div class="mb-3">
            <label class="form-label">Area Parkir</label>
            <select name="id_area" class="form-select" required>
                <option value="">Pilih Area</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id_area }}">
                        {{ $area->nama_area }} ({{ $area->terisi }}/{{ $area->kapasitas }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kendaraan Masuk</button>
        <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script>
document.getElementById('id_kendaraan').addEventListener('change', function () {
    const jenis = this.options[this.selectedIndex].dataset.jenis;
    const tarif = document.getElementById('id_tarif');
    tarif.value = '';
    for (let i = 0; i < tarif.options.length; i++) {
        if (tarif.options[i].dataset.jenis === jenis) {
            tarif.selectedIndex = i;
            break;
        }
    }
});
</script>
@endsection