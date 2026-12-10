@extends('layouts.admin')

@section('title', 'Detail Profil Pengguna')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Profil Pengguna</h1>
    <div>
        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-edit mr-1"></i> Edit Profil
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Informasi Lengkap Akun #{{ $user->id }}</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
            <tr>
                <th width="25%" class="bg-light">Nama Lengkap</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th class="bg-light">Email</th>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <th class="bg-light">Role / Hak Akses</th>
                <td>
                    <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : 'primary' }} text-uppercase px-2 py-1">
                        {{ $user->role }}
                    </span>
                </td>
            </tr>
            <tr>
                <th class="bg-light">Nomor HP</th>
                <td>{{ $user->phone_number ?? '-' }}</td>
            </tr>
            <tr>
                <th class="bg-light">Alamat</th>
                <td>{{ $user->address ?? '-' }}</td>
            </tr>
            <tr>
                <th class="bg-light">Tanggal Dibuat</th>
                <td>{{ $user->created_at->format('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <th class="bg-light">Terakhir Diperbarui</th>
                <td>{{ $user->updated_at->format('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
        </div>
    </div>
</div>
@endsection