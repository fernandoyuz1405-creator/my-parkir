@extends('layouts.app')
@section('content')
<h3>Log Aktivitas</h3>
<div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $i => $log)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $log->user->nama_lengkap ?? '-' }}</td>
                <td>{{ $log->aktivitas }}</td>
                <td>{{ \Carbon\Carbon::parse($log->waktu_aktivitas)->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
