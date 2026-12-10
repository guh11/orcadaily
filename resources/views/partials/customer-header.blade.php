@php
  $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

<div id="top-marquee" class="bg-[#0B3B24] text-on-primary-dark border-b border-white/10 relative z-40">
  <div class="w-full px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-4">
    <div class="flex-1 flex flex-wrap items-center justify-center gap-x-2 gap-y-0.5 text-center font-label text-[11px] sm:text-xs font-semibold tracking-wide text-[#9AE66E]">
      <span>GRATIS ONGKIR AREA BATAM MIN. RP 100.000</span>
      <span class="hidden sm:inline text-white/50" aria-hidden="true">&bull;</span>
      <span class="text-white">SIAP MASAK DALAM 5 MENIT</span>
      <span class="hidden md:inline text-white/50" aria-hidden="true">&bull;</span>
      <span class="hidden md:inline">100% HALAL &amp; TANPA PENGAWET</span>
    </div>
    <button type="button" onclick="document.getElementById('top-marquee').classList.add('hidden')" aria-label="Tutup pengumuman" class="text-white/75 hover:text-white shrink-0">
      <span class="material-symbols-outlined text-sm" aria-hidden="true">close</span>
    </button>
  </div>
</div>

<div class="sticky top-3 z-40 px-4 sm:px-6 lg:px-8 pointer-events-none">
  <header class="w-full rounded-full bg-white/95 backdrop-blur-md border border-black/5 shadow-lg px-4 sm:px-6 py-2 flex items-center justify-between gap-4 pointer-events-auto relative">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
      <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
        style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; flex-shrink: 0;"
        class="border border-outline-variant">
      <span class="font-headline text-title-lg text-[#0F5132]">Orca Daily</span>
    </a>

    <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1">
      <a href="{{ route('home') }}"
         class="px-4 py-1.5 rounded-full font-label text-label-md transition-colors duration-state-change {{ request()->routeIs('home') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:text-primary' }}">
        Beranda
      </a>
      <a href="{{ route('products.index') }}"
         class="px-4 py-1.5 rounded-full font-label text-label-md transition-colors duration-state-change {{ request()->routeIs('products.*') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:text-primary' }}">
        Katalog
      </a>
      <a href="{{ route('promo.index') }}"
         class="px-4 py-1.5 rounded-full font-label text-label-md inline-flex items-center gap-1.5 transition-colors duration-state-change {{ request()->routeIs('promo.index') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:text-primary' }}">
        <span>Promo</span>
        <span class="bg-promo-accent text-white px-1.5 py-0.5 rounded-full font-label text-[10px] font-bold leading-none">HOT</span>
      </a>
    </nav>

    <div class="flex items-center gap-2 shrink-0">
      <button type="button" onclick="document.getElementById('search-overlay').classList.remove('hidden')" aria-label="Cari menu"
        class="w-10 h-10 rounded-full text-on-surface hover:bg-surface-container-low hover:text-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
      </button>

      @unless ($isAdmin)
        <button type="button" onclick="document.getElementById('cart-drawer').classList.remove('hidden')" aria-label="Buka keranjang belanja"
          class="relative w-10 h-10 rounded-full text-on-surface hover:bg-surface-container-low hover:text-primary flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_cart</span>
          <span id="cart-count" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-promo-accent text-white font-label text-[10px] font-bold flex items-center justify-center tabular-nums">0</span>
        </button>
      @endunless

      <div class="dropdown">
        <button type="button" id="profileDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu Profil"
          class="orca-profile-toggle dropdown-toggle inline-flex items-center gap-2 bg-[#0F5132] text-white hover:bg-[#0B3B24] rounded-full px-3.5 sm:px-4 py-2 font-label text-label-md transition-colors duration-state-change border-0">
          <i class="bi bi-person-circle text-base leading-none" aria-hidden="true"></i>
          <span class="hidden sm:inline">{{ auth()->check() ? \Illuminate\Support\Str::words(auth()->user()->name, 1, '') : 'Profil' }}</span>
          <i class="bi bi-chevron-down text-[11px] leading-none orca-profile-chevron" aria-hidden="true"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end orca-profile-menu" aria-labelledby="profileDropdownBtn">
          <li class="px-3 pt-3 pb-2 text-center">
            <div class="orca-profile-avatar mx-auto mb-2">
              @auth
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
              @else
                <i class="bi bi-person" aria-hidden="true"></i>
              @endauth
            </div>
            <p class="font-title text-label-lg text-on-surface font-bold truncate mb-0">
              {{ auth()->check() ? auth()->user()->name : 'Tamu Orca Daily' }}
            </p>
            <p class="font-body text-label-sm text-on-surface-variant truncate mb-0">
              @auth
                {{ $isAdmin ? 'Admin' : auth()->user()->email }}
              @else
                Belum masuk akun
              @endauth
            </p>
          </li>

          <li><hr class="dropdown-divider my-1 border-outline-variant"></li>

          @if ($isAdmin)
            <li>
              <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Kembali ke Dashboard Admin</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                <i class="bi bi-person" aria-hidden="true"></i>
                <span>Profil Saya</span>
              </a>
            </li>
          @elseif (auth()->check())
            <li>
              <a class="dropdown-item {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                <i class="bi bi-person" aria-hidden="true"></i>
                <span>Profil Saya</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">
                <i class="bi bi-truck" aria-hidden="true"></i>
                <span>Lacak Pesanan</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('payment.confirm') ? 'active' : '' }}" href="{{ route('payment.confirm') }}">
                <i class="bi bi-receipt" aria-hidden="true"></i>
                <span>Konfirmasi Pembayaran</span>
              </a>
            </li>
          @else
            <li>
              <a class="dropdown-item {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">
                <i class="bi bi-truck" aria-hidden="true"></i>
                <span>Lacak Pesanan</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('payment.confirm') ? 'active' : '' }}" href="{{ route('payment.confirm') }}">
                <i class="bi bi-receipt" aria-hidden="true"></i>
                <span>Konfirmasi Pembayaran</span>
              </a>
            </li>
          @endif

          <li><hr class="dropdown-divider my-1 border-outline-variant"></li>

          @auth
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item orca-logout text-error">
                  <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                  <span>Keluar</span>
                </button>
              </form>
            </li>
          @else
            <li>
              <a class="dropdown-item" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                <span>Masuk / Daftar</span>
              </a>
            </li>
          @endauth
        </ul>
      </div>

      <button type="button" onclick="document.getElementById('mobile-nav-drawer').classList.toggle('hidden')" aria-label="Buka menu navigasi"
        class="lg:hidden w-10 h-10 rounded-full bg-surface-container-low text-on-surface hover:bg-frost-mint flex items-center justify-center">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
      </button>
    </div>
  </header>

  <div id="mobile-nav-drawer" class="hidden lg:hidden max-w-6xl mx-auto mt-2 rounded-xl bg-white border border-outline-variant shadow-xl p-4 pointer-events-auto">
    <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
      <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg font-label text-label-lg {{ request()->routeIs('home') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:bg-surface-container-low' }}">Beranda</a>
      <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-lg font-label text-label-lg {{ request()->routeIs('products.*') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:bg-surface-container-low' }}">Katalog</a>
      <a href="{{ route('promo.index') }}" class="px-4 py-2.5 rounded-lg font-label text-label-lg flex items-center justify-between {{ request()->routeIs('promo.index') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:bg-surface-container-low' }}">
        <span>Promo &amp; Deals</span>
        <span class="bg-promo-accent text-white px-2 py-0.5 rounded-full font-label text-label-sm">HOT</span>
      </a>
      <div class="pt-2 mt-2 border-t border-outline-variant grid grid-cols-2 gap-2">
        @if ($isAdmin)
          <a href="{{ route('admin.dashboard') }}" class="col-span-2 text-center px-4 py-2 rounded-full bg-primary text-on-primary font-label text-label-md">Kembali ke Dashboard Admin</a>
        @else
          <a href="{{ route('orders.track') }}" class="text-center px-4 py-2 rounded-full {{ request()->routeIs('orders.track') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface' }} font-label text-label-md">Pesanan Saya</a>
          <a href="{{ route('user.profile') }}" class="text-center px-4 py-2 rounded-full {{ request()->routeIs('user.profile') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface' }} font-label text-label-md">Profil Saya</a>
          <a href="{{ route('payment.confirm') }}" class="col-span-2 text-center px-4 py-2 rounded-full {{ request()->routeIs('payment.confirm') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface' }} font-label text-label-md">Konfirmasi Pembayaran</a>
        @endif
      </div>
    </nav>
  </div>
</div>
