@extends('layouts.app') 
@section('content') 
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data User</h3>
    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
        + Tambah User
    </a>
</div> 
<table class="table table-bordered table-striped"> 
    <thead> 
        <tr> 
            <th>#</th> 
            <th>Nama Lengkap</th> 
            <th>Username</th> 
            <th>Role</th> 
            <th>Status</th> 
            <th>Aksi</th> 
        </tr> 
    </thead> 
    <tbody> 
        @foreach($users as $i => $user) 
        <tr> 
            <td>{{ $users->firstItem() + $i }}</td> 
            <td><strong>{{ $user->nama_lengkap }}</strong></td> 
            <td>{{ $user->username }}</td> 
            <td>{{ $user->role }}</td> 
            <td>{{ $user->status_aktif ? 'Aktif' : 'Nonaktif' }}</td> 
            <td> 
                <a href="{{ route('admin.user.edit', $user->id_user) }}" class="btn btn-sm btn
warning">Edit</a> 
                <form action="{{ route('admin.user.destroy', $user->id_user) }}" method="POST" 
class="d-inline" 
                      onsubmit="return confirm('Yakin hapus user ini?')"> 
                    @csrf @method('DELETE') 
                    <button class="btn btn-sm btn-danger">Hapus</button> 
                </form> 
            </td> 
        </tr> 
        @endforeach 
    </tbody> 
</table> 
{{ $users->links() }} 
@endsection