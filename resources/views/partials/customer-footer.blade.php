<footer class="bg-primary-dark text-on-primary-dark pt-section overflow-hidden mt-auto">
  <div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 md:grid-cols-4 gap-gutter-xl pb-gutter-xl">
    <div class="md:col-span-2 flex flex-col gap-gutter-sm">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-3 w-fit">
        <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0;"
          class="border border-white/20">
        <span class="font-headline text-headline-md text-lime-fresh">Orca Daily</span>
      </a>
      <p class="font-body text-body-md text-on-primary-dark/80 max-w-md">
        UMKM Lauk &amp; Makanan Frozen Food Praktis di Batam. Segar dari freezer, hangat di meja makan keluarga dalam 5 menit.
      </p>
    </div>
    <div class="flex flex-col gap-gutter-sm">
      <h3 class="font-title text-title-md">Navigasi</h3>
      <a href="{{ route('home') }}" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Beranda</a>
      <a href="{{ route('products.index') }}" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Katalog Menu</a>
      <a href="{{ route('promo.index') }}" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Promo &amp; Voucher</a>
      <a href="{{ route('orders.checkout') }}" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Checkout</a>
      <a href="{{ route('orders.track') }}" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Lacak Pesanan</a>
      <a href="{{ route('home') }}#konfirmasi" class="font-body text-body-md text-on-primary-dark/80 hover:text-lime-fresh">Konfirmasi Bayar</a>
    </div>
    <div class="flex flex-col gap-gutter-sm">
      <h3 class="font-title text-title-md">Batam &amp; Pembayaran</h3>
      <p class="font-body text-body-md text-on-primary-dark/80">Jl. Raja Ali Haji, Sungai Jodoh, Batam</p>
      <p class="font-body text-body-md text-on-primary-dark/80 tabular-nums">WA: +62 812-7000-4521</p>
      <span class="inline-block w-fit font-label text-label-sm bg-primary text-frost-mint px-gutter-sm py-gutter-xs rounded">QRIS &bull; BCA &bull; Mandiri</span>
    </div>
  </div>
  <div class="max-w-7xl mx-auto px-gutter-lg pt-gutter-md border-t border-on-primary-dark/15 text-center">
    <p class="font-display footer-giant-mark text-frost-mint/45 select-none">ORCA DAILY</p>
  </div>
</footer>

<div id="search-overlay" class="hidden fixed inset-0 z-50 bg-primary-dark/80 backdrop-blur-md flex items-start justify-center pt-section px-gutter-lg">
  <div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl p-gutter-xl shadow-2xl flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between">
      <h2 class="font-headline text-title-lg text-on-surface">Cari Menu Orca Daily</h2>
      <button type="button" onclick="document.getElementById('search-overlay').classList.add('hidden')" aria-label="Tutup pencarian" class="text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">close</span>
      </button>
    </div>
    <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Ketik ayam ungkep, ceker pedas, sambal..."
        class="flex-1 rounded-full border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-sm font-body text-body-lg focus:border-primary focus:ring-1 focus:ring-primary">
      <button type="submit" class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-lg py-gutter-sm font-label text-label-lg">Cari</button>
    </form>
  </div>
</div>

<div id="cart-drawer" class="hidden fixed inset-0 z-50 bg-primary-dark/60 backdrop-blur-sm flex justify-end">
  <div class="w-full max-w-md bg-surface-container-lowest min-h-screen p-gutter-xl flex flex-col gap-gutter-lg shadow-2xl">
    <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
      <h2 class="font-headline text-headline-md text-on-surface">Keranjang Belanja</h2>
      <button type="button" onclick="document.getElementById('cart-drawer').classList.add('hidden')" aria-label="Tutup keranjang" class="text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">close</span>
      </button>
    </div>
    <div class="flex-1 overflow-y-auto flex flex-col gap-3">
      <div id="cart-items-list" class="flex flex-col gap-3"></div>
      <div id="cart-empty-state" class="text-center py-10 text-on-surface-variant">
        <span class="material-symbols-outlined text-4xl text-primary/40 mb-2" aria-hidden="true">shopping_bag</span>
        <p class="font-body text-body-md">Keranjang masih kosong. Yuk pilih lauk favoritmu!</p>
      </div>
    </div>
    <div class="border-t border-outline-variant pt-4 flex flex-col gap-3">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-lg text-on-surface-variant">Subtotal</span>
        <strong id="cart-subtotal" class="font-headline text-title-lg text-primary tabular-nums">Rp 0</strong>
      </div>
      <a href="{{ route('orders.checkout') }}" data-checkout-link onclick="document.getElementById('cart-drawer').classList.add('hidden')"
        class="w-full inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-dark rounded-full py-gutter-sm min-h-12 font-label text-label-lg transition-colors">
        Checkout Sekarang
      </a>
    </div>
  </div>
</div>

<div id="cart-toast" class="hidden fixed bottom-6 right-6 z-50 bg-primary-dark text-on-primary-dark px-gutter-lg py-gutter-sm rounded-full shadow-xl border border-lime-fresh flex items-center gap-gutter-sm">
  <span class="material-symbols-outlined text-lime-fresh text-title-md" aria-hidden="true">check_circle</span>
  <span id="cart-toast-text" class="font-label text-label-md">Ditambahkan ke keranjang</span>
</div>
