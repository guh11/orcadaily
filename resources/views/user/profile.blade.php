@extends('layouts.app')

@section('title', 'Profil Saya')
@section('description', 'Pengaturan dan pembaruan informasi profil akun pelanggan Orca Daily Batam.')

@section('content')
<main class="flex-1 -mt-16 orca-bs-scope">
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-4 border-b border-white/10">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 pb-2">
                <div>
                    <span class="font-label text-label-md text-lime-fresh text-uppercase">Pengaturan Akun</span>
                    <h1 class="font-display text-headline-lg text-white mt-1 mb-1">Profil Saya</h1>
                    <p class="font-body text-body-md text-frost-mint mb-0">
                        Kelola informasi kontak, alamat pengiriman default, dan keamanan kata sandi akunmu.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('orders.track') }}" class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                        <i class="bi bi-bag-check me-1"></i> Pesanan Saya
                    </a>
                    <a href="{{ route('user.profile') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-success">
                        <i class="bi bi-person-gear me-1"></i> Profil Saya
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4 align-items-start">
            {{-- Ringkasan Profil --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-3 shadow-sm orca-avatar-circle">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h2 class="h5 fw-bold mb-1 text-dark text-break">{{ $user->name }}</h2>
                        <p class="text-muted small mb-2 text-break">{{ $user->email }}</p>
                        <span class="badge rounded-pill px-3 py-1 {{ $user->role === 'admin' ? 'bg-danger-subtle text-danger-emphasis' : 'bg-success-subtle text-success-emphasis' }} text-uppercase">
                            {{ $user->role }}
                        </span>

                        <hr class="my-4">
                        <div class="text-start small d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted d-block">No. HP / WhatsApp</span>
                                <strong class="text-dark">{{ $user->phone_number ?: 'Belum diatur' }}</strong>
                            </div>
                            <div>
                                <span class="text-muted d-block">Alamat Pengiriman</span>
                                <strong class="text-dark text-break">{{ $user->address ?: 'Belum diatur' }}</strong>
                            </div>
                            <div>
                                <span class="text-muted d-block">Bergabung Sejak</span>
                                <strong class="text-dark">{{ $user->created_at->format('d M Y') }}</strong>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex flex-column gap-2">
                            @if ($user->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill fw-semibold w-100">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                                </a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="w-100">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger rounded-pill fw-semibold w-100">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Edit Profil --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h6 fw-bold mb-0 text-dark">Edit Informasi Profil</h2>
                    </div>
                    <div class="card-body p-4">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('user.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" autocomplete="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold small text-dark">Email</label>
                                    <input type="email" name="email" id="email" autocomplete="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="phone_number" class="form-label fw-semibold small text-dark">Nomor HP / WhatsApp</label>
                                    <input type="tel" name="phone_number" id="phone_number" autocomplete="tel" class="form-control @error('phone_number') is-invalid @enderror"
                                           placeholder="08xxxxxxxxxx"
                                           value="{{ old('phone_number', $user->phone_number) }}">
                                </div>

                                <div class="col-md-12">
                                    <label for="address" class="form-label fw-semibold small text-dark">Alamat Lengkap</label>
                                    <textarea name="address" id="address" rows="3" class="form-control"
                                              placeholder="Nama jalan, nomor rumah, kecamatan, Batam">{{ old('address', $user->address) }}</textarea>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h3 class="h6 fw-bold mb-1 text-dark">
                                Ganti Password
                                <span class="text-muted fw-normal small">(Kosongkan jika tidak ingin mengubah)</span>
                            </h3>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label for="password" class="form-label small fw-semibold text-dark">Password Baru</label>
                                    <input type="password" name="password" id="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Minimal 8 karakter">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label small fw-semibold text-dark">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
