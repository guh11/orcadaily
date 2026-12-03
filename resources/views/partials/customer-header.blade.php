<div id="top-marquee" class="bg-[#0B3B24] text-on-primary-dark border-b border-white/10 relative z-40">
  <div class="w-full px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-4">
    <div class="flex-1 text-center font-label text-[11px] sm:text-xs font-semibold tracking-wide text-[#9AE66E] overflow-x-auto whitespace-nowrap">
      <span>GRATIS ONGKIR AREA BATAM MIN. RP 100.000</span>
      <span class="mx-2 text-white/50" aria-hidden="true">&bull;</span>
      <span class="text-white">SIAP MASAK DALAM 5 MENIT</span>
      <span class="mx-2 text-white/50" aria-hidden="true">&bull;</span>
      <span>100% HALAL &amp; TANPA PENGAWET</span>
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
      <a href="{{ route('orders.track') }}"
         class="px-4 py-1.5 rounded-full font-label text-label-md transition-colors duration-state-change {{ request()->routeIs('orders.track') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:text-primary' }}">
        Lacak Pesanan
      </a>
    </nav>

    <div class="flex items-center gap-2 shrink-0">
      <button type="button" onclick="document.getElementById('search-overlay').classList.remove('hidden')" aria-label="Cari menu"
        class="w-9 h-9 rounded-full text-on-surface hover:bg-surface-container-low hover:text-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
      </button>

      <button type="button" onclick="document.getElementById('cart-drawer').classList.remove('hidden')" aria-label="Buka keranjang belanja"
        class="relative w-9 h-9 rounded-full text-on-surface hover:bg-surface-container-low hover:text-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_cart</span>
        <span id="cart-count" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-promo-accent text-white font-label text-[10px] font-bold flex items-center justify-center tabular-nums">0</span>
      </button>

      @auth
        <div class="relative hidden sm:block" id="orcaAccountWrap">
          <button type="button" id="orcaAccountBtn" aria-expanded="false" aria-controls="orcaAccountMenu"
            class="inline-flex items-center gap-1.5 bg-[#0F5132] text-white hover:bg-[#0B3B24] rounded-full px-4 py-2 font-label text-label-md transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
            <span>{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">expand_more</span>
          </button>

          <div id="orcaAccountMenu" class="hidden absolute right-0 top-full mt-2 w-60 bg-white border border-outline-variant rounded-xl shadow-xl p-2 z-50">
            <div class="px-3 py-2 border-b border-outline-variant mb-1">
              <p class="font-title text-title-md text-on-surface truncate">{{ auth()->user()->name }}</p>
              <p class="font-body text-body-md text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('user.profile') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-md text-on-surface hover:bg-surface-container-low hover:text-primary">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
              <span>Profil Saya</span>
            </a>
            @if (auth()->user()->isAdmin())
              <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-md text-primary hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Dashboard Admin</span>
              </a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="mt-1 pt-1 border-t border-outline-variant">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-md text-error hover:bg-promo-container text-left">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                <span>Keluar</span>
              </button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}"
          class="hidden sm:inline-flex items-center justify-center bg-[#0F5132] text-white hover:bg-[#0B3B24] rounded-full px-5 py-2 font-label text-label-md transition-colors duration-state-change">
          Masuk
        </a>
      @endauth

      <button type="button" onclick="document.getElementById('mobile-nav-drawer').classList.toggle('hidden')" aria-label="Buka menu navigasi"
        class="lg:hidden w-9 h-9 rounded-full bg-surface-container-low text-on-surface hover:bg-frost-mint flex items-center justify-center">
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
      <a href="{{ route('orders.track') }}" class="px-4 py-2.5 rounded-lg font-label text-label-lg {{ request()->routeIs('orders.track') ? 'bg-frost-mint text-on-frost-mint' : 'text-on-surface hover:bg-surface-container-low' }}">Lacak Pesanan</a>
      <a href="{{ route('home') }}#konfirmasi" class="px-4 py-2.5 rounded-lg font-label text-label-lg text-on-surface hover:bg-surface-container-low">Konfirmasi Bayar</a>
      <div class="pt-2 mt-2 border-t border-outline-variant flex flex-wrap gap-2">
        @auth
          <a href="{{ route('user.profile') }}" class="flex-1 text-center px-4 py-2 rounded-full bg-surface-container-low text-on-surface font-label text-label-md">Profil</a>
          @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center px-4 py-2 rounded-full bg-primary text-on-primary font-label text-label-md">Admin</a>
          @endif
          <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full px-4 py-2 rounded-full bg-promo-container text-on-promo-container font-label text-label-md">Keluar</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-full bg-primary text-on-primary font-label text-label-md">Masuk</a>
          <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-full border border-outline-variant text-on-surface font-label text-label-md">Daftar</a>
        @endauth
      </div>
    </nav>
  </div>
</div>
