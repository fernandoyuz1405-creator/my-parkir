
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MY PARKIR')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">MY PARKIR — {{ ucfirst(auth()->user()->role) }}</span>
    <span class="text-white">{{ auth()->user()->nama_lengkap }}</span>
</nav>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-light vh-100 p-3">
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark w-100 mb-2 text-start">Dashboard</a>
                <a href="{{ route('admin.user.index') }}" class="btn btn-dark w-100 mb-2 text-start">Data User</a>
                <a href="{{ route('admin.tarif.index') }}" class="btn btn-dark w-100 mb-2 text-start">Tarif Parkir</a>
                <a href="{{ route('admin.area.index') }}" class="btn btn-dark w-100 mb-2 text-start">Area Parkir</a>
                <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-dark w-100 mb-2 text-start">Kendaraan</a>
                <a href="{{ route('admin.log.index') }}" class="btn btn-dark w-100 mb-2 text-start">Log Aktivitas</a>
            @elseif(auth()->user()->role == 'petugas')
                <a href="{{ route('petugas.dashboard') }}" class="btn btn-dark w-100 mb-2 text-start">Dashboard</a>
                <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-dark w-100 mb-2 text-start">Transaksi</a>
            @elseif(auth()->user()->role == 'owner')
                <a href="{{ route('owner.dashboard') }}" class="btn btn-dark w-100 mb-2 text-start">Dashboard</a>
                <a href="{{ route('owner.rekap.index') }}" class="btn btn-dark w-100 mb-2 text-start">Rekap Transaksi</a>
            @endif
            <hr>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
        <div class="col-md-10 p-4">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
