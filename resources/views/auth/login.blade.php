<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Orca Daily</title>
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
      <div class="w-full max-w-[420px] flex flex-col gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-gutter-sm w-fit">
          <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
            style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
          <span class="font-headline text-lg text-primary">Orca Daily</span>
        </a>

        <div>
          <h1 class="font-display text-3xl font-extrabold text-on-surface">Selamat Datang Kembali</h1>
          <p class="font-body text-sm text-on-surface-variant mt-gutter-xs">Masuk ke akun Anda untuk melanjutkan belanja dan menulis ulasan.</p>
        </div>

        <div class="grid grid-cols-2 bg-frost-mint/60 p-gutter-xs rounded-full">
          <a href="{{ route('login') }}" aria-current="page" class="text-center bg-primary text-on-primary rounded-full py-2.5 font-label text-sm font-semibold shadow-sm">Masuk</a>
          <a href="{{ route('register') }}" class="text-center text-on-surface hover:text-primary rounded-full py-2.5 font-label text-sm font-semibold transition-colors">Daftar Akun</a>
        </div>

        @if (session('success'))
          <div class="bg-surface-container-low text-primary border border-primary/20 rounded-lg px-4 py-3 text-sm font-medium" role="status">
            {{ session('success') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="bg-promo-container text-on-promo-container rounded-lg px-4 py-3 text-sm">
            <ul class="list-disc pl-4 space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-gutter-md" onsubmit="this.querySelector('[type=submit]').disabled = true; this.querySelector('[type=submit]').textContent = 'Memproses...';">
          @csrf
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-xs font-semibold text-on-surface">Email</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
              <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus autocomplete="email"
                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest pl-10 pr-4 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
            </div>
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-xs font-semibold text-on-surface">Password</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
              <input type="password" name="password" id="password" placeholder="Masukkan password" required autocomplete="current-password"
                class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest pl-10 pr-10 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
              <button type="button" onclick="togglePasswordField('password', 'eye-login')" aria-label="Tampilkan kata sandi"
                class="absolute right-2 w-8 h-8 rounded-full text-on-surface-variant hover:text-primary hover:bg-surface-container-low flex items-center justify-center transition-colors">
                <span id="eye-login" class="material-symbols-outlined text-base" aria-hidden="true">visibility</span>
              </button>
            </div>
          </label>

          <button type="submit" class="w-full bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-70 rounded-lg py-3 font-label text-sm font-semibold shadow-md transition-colors">
            Masuk
          </button>
        </form>

        <div class="flex items-center gap-gutter-md" aria-hidden="true">
          <div class="h-px flex-1 bg-outline-variant"></div>
          <span class="font-label text-[11px] text-on-surface-variant uppercase tracking-wider">atau</span>
          <div class="h-px flex-1 bg-outline-variant"></div>
        </div>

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

  <script>
    function togglePasswordField(inputId, eyeId) {
      var input = document.getElementById(inputId);
      var eye = document.getElementById(eyeId);
      if (!input || !eye) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      eye.textContent = input.type === 'password' ? 'visibility' : 'visibility_off';
    }
  </script>
</body>
</html>
