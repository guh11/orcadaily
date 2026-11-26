@extends('layouts.admin')

@section('title', 'Edit Profil Pengguna')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Profil: {{ $user->name }}</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Nomor HP</label>
                    <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
                </div>

                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Role Hak Akses <span class="text-danger">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer (Pelanggan)</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
                    </select>
                </div>

                <div class="col-12 form-group">
                    <label class="font-weight-bold">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="col-12">
                    <hr>
                    <p class="text-muted small mb-2">Isi kolom di bawah ini <strong>hanya jika</strong> ingin mereset password pengguna.</p>
                </div>

                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                </div>

                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">
                <i class="fas fa-save mr-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection