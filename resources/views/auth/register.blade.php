<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — Orca Daily</title>
  <meta name="theme-color" content="#0F5132">
  <link rel="icon" type="image/jpeg" href="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary': '#0F5132',
            'on-primary': '#FFFFFF',
            'primary-dark': '#0B3B24',
            'on-primary-dark': '#FFFFFF',
            'frost-mint': '#CFEFE0',
            'lime-fresh': '#B8F26B',
            'on-lime-fresh': '#0B3B24',
            'surface-container-lowest': '#FFFFFF',
            'surface-container-low': '#E8F5EE',
            'on-surface': '#1F2937',
            'on-surface-variant': '#4B5563',
            'outline-variant': '#E5E7EB',
            'error': '#BA1A1A',
            'promo-container': '#FFEDEA',
            'on-promo-container': '#8E1408',
          },
          fontFamily: {
            'display': ['"Bricolage Grotesque"', 'sans-serif'],
            'headline': ['"Bricolage Grotesque"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('asset/css/orca-store.css') }}?v={{ filemtime(public_path('asset/css/orca-store.css')) }}">
</head>
<body class="bg-surface-container-lowest text-on-surface font-body antialiased">
  <main class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
    @include('auth._visual')

    <section class="lg:col-span-6 bg-surface-container-lowest px-gutter-lg py-gutter-xl sm:p-gutter-xl flex flex-col items-center justify-center min-h-screen">
      <div class="w-full max-w-[440px] flex flex-col gap-gutter-md">
        <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-gutter-sm w-fit">
          <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
            style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
          <span class="font-headline text-lg text-primary">Orca Daily</span>
        </a>

        <div>
          <h1 class="font-display text-3xl font-extrabold text-on-surface">Buat Akun Orca Daily</h1>
          <p class="font-body text-sm text-on-surface-variant mt-gutter-xs">Daftar sebagai pelanggan Orca Daily Frozen Food Batam.</p>
        </div>

        <div class="grid grid-cols-2 bg-frost-mint/60 p-gutter-xs rounded-full">
          <a href="{{ route('login') }}" class="text-center text-on-surface hover:text-primary rounded-full py-2.5 font-label text-sm font-semibold transition-colors">Masuk</a>
          <a href="{{ route('register') }}" aria-current="page" class="text-center bg-primary text-on-primary rounded-full py-2.5 font-label text-sm font-semibold shadow-sm">Daftar Akun</a>
        </div>

        @if ($errors->any())
          <div class="bg-promo-container text-on-promo-container rounded-lg px-4 py-3 text-sm">
            <ul class="list-disc pl-4 space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-3" onsubmit="this.querySelector('[type=submit]').disabled = true; this.querySelector('[type=submit]').textContent = 'Memproses...';">
          @csrf
          <label class="flex flex-col gap-1">
            <span class="font-label text-xs font-semibold text-on-surface">Nama Lengkap <span class="text-error">*</span></span>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autocomplete="name"
              class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
          </label>

          <label class="flex flex-col gap-1">
            <span class="font-label text-xs font-semibold text-on-surface">Email <span class="text-error">*</span></span>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email"
              class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
          </label>

          <label class="flex flex-col gap-1">
            <span class="font-label text-xs font-semibold text-on-surface">Nomor HP / WhatsApp</span>
            <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" placeholder="0812xxxxxxxx" autocomplete="tel"
              class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
          </label>

          <label class="flex flex-col gap-1">
            <span class="font-label text-xs font-semibold text-on-surface">Alamat Pengiriman</span>
            <textarea name="address" id="address" rows="2" placeholder="Alamat lengkap di Batam..."
              class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">{{ old('address') }}</textarea>
          </label>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex flex-col gap-1">
              <span class="font-label text-xs font-semibold text-on-surface">Password <span class="text-error">*</span></span>
              <input type="password" name="password" id="password" placeholder="Min. 8 karakter" required autocomplete="new-password"
                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-xs font-semibold text-on-surface">Konfirmasi Password <span class="text-error">*</span></span>
              <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password"
                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
          </div>

          <button type="submit" class="w-full bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-70 rounded-lg py-3 font-label text-sm font-semibold shadow-md transition-colors mt-1">
            Daftar Sekarang
          </button>
        </form>

        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-gutter-sm w-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:bg-frost-mint/40 rounded-lg px-gutter-md py-2.5 font-label text-sm font-semibold transition-colors">
          <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">shopping_bag</span>
          <span>Lanjut Pesan sebagai Tamu (Guest)</span>
        </a>

        <div class="text-center">
          <a href="{{ route('home') }}" class="font-label text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda</span>
          </a>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
