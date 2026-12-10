<footer class="bg-primary-dark text-on-primary-dark border-t border-white/10 mt-auto">
  <div class="max-w-7xl mx-auto px-gutter-lg pt-10 pb-8">
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-8 pb-8 border-b border-on-primary-dark/15">
      <div class="flex flex-col gap-3 max-w-lg">
        <div class="inline-flex items-center gap-3 w-fit">
          <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
            style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover; flex-shrink: 0;"
            class="border border-white/20 shadow-sm">
          <span class="font-headline text-headline-md text-lime-fresh">Orca Daily</span>
        </div>
        <p class="font-body text-body-md text-on-primary-dark/80 mb-0 leading-relaxed">
          UMKM Lauk &amp; Makanan Frozen Food Praktis di Batam. Segar dari freezer, hangat di meja makan keluarga dalam 5 menit.
        </p>
      </div>

      <div class="flex flex-col gap-1.5 md:text-right">
        <span class="font-label text-label-sm uppercase tracking-wider text-lime-fresh">Kontak &amp; Lokasi</span>
        <p class="font-body text-body-md text-on-primary-dark/85 mb-0">Jl. Raja Ali Haji, Sungai Jodoh, Batam</p>
        <p class="font-body text-body-md text-on-primary-dark/85 tabular-nums mb-0">WhatsApp: +62 812-7000-4521</p>
      </div>
    </div>

    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="font-body text-body-md text-on-primary-dark/70 mb-0">
        &copy; {{ date('Y') }} Orca Daily Batam. Seluruh hak cipta dilindungi.
      </p>
      <ul class="flex flex-wrap items-center gap-2 list-none m-0 p-0" aria-label="Metode pembayaran">
        <li class="font-label text-label-sm bg-white/10 border border-white/15 text-frost-mint px-3 py-1 rounded-md">QRIS</li>
        <li class="font-label text-label-sm bg-white/10 border border-white/15 text-frost-mint px-3 py-1 rounded-md">BCA</li>
        <li class="font-label text-label-sm bg-white/10 border border-white/15 text-frost-mint px-3 py-1 rounded-md">Mandiri</li>
      </ul>
    </div>
  </div>
</footer>

<div id="search-overlay" data-overlay role="dialog" aria-modal="true" aria-label="Pencarian menu" class="hidden fixed inset-0 z-50 bg-primary-dark/80 backdrop-blur-md flex items-start justify-center pt-section px-gutter-lg">
  <div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl p-gutter-xl shadow-2xl flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between">
      <h2 class="font-headline text-title-lg text-on-surface">Cari Menu Orca Daily</h2>
      <button type="button" onclick="document.getElementById('search-overlay').classList.add('hidden')" aria-label="Tutup pencarian" class="text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">close</span>
      </button>
    </div>
    <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
      <label for="overlay-q" class="sr-only">Cari menu</label>
      <input id="overlay-q" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik ayam ungkep, ceker pedas, sambal..."
        class="flex-1 rounded-full border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-sm font-body text-body-lg focus:border-primary focus:ring-1 focus:ring-primary">
      <button type="submit" class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-lg py-gutter-sm font-label text-label-lg">Cari</button>
    </form>
  </div>
</div>

@unless (auth()->check() && auth()->user()->isAdmin())
<div id="cart-drawer" data-overlay role="dialog" aria-modal="true" aria-label="Keranjang belanja" class="hidden fixed inset-0 z-50 bg-primary-dark/60 backdrop-blur-sm flex justify-end">
  <div class="w-full max-w-md bg-surface-container-lowest h-full p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg shadow-2xl">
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
@endunless

<div id="cart-toast" role="status" aria-live="polite" class="hidden fixed bottom-6 right-4 sm:right-6 left-4 sm:left-auto justify-center z-50 bg-primary-dark text-on-primary-dark px-gutter-lg py-gutter-sm rounded-full shadow-xl border border-lime-fresh flex items-center gap-gutter-sm">
  <span class="material-symbols-outlined text-lime-fresh text-title-md" aria-hidden="true">check_circle</span>
  <span id="cart-toast-text" class="font-label text-label-md">Ditambahkan ke keranjang</span>
</div>
