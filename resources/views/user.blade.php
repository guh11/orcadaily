@extends('layouts.app')

@section('title', 'Beranda — Lauk & Frozen Food Praktis Batam')
@section('description', 'Orca Daily Batam menyediakan aneka lauk ungkep, frozen food, dan sambal rumahan 100% halal tanpa pengawet, siap saji dalam 5 menit.')

@section('content')
  @php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
    $resolveImg = function ($path) {
        if (! empty($path) && $path !== 'img') {
            $clean = ltrim($path, '/');
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            if (file_exists(public_path('storage/' . $clean))) {
                return asset('storage/' . $clean);
            }
        }
        return file_exists(public_path('asset/img/POSTER.jpg'))
            ? asset('asset/img/POSTER.jpg')
            : asset('asset/img/LOGO ORCA DAILY.jpg');
    };
    $categories = $products->pluck('category_name')->filter()->unique(fn ($c) => strtolower($c))->values();
    $sambalFocusClass = function ($path) {
        $raw = strtolower((string) $path);
        if (str_contains($raw, 'sambal bawang')) return 'orca-product-img--sambal-bawang';
        if (str_contains($raw, 'sambal terasi')) return 'orca-product-img--sambal-terasi';
        return '';
    };
    $spotPositions = [
        'top: 28%; left: 18%;',
        'top: 52%; left: 8%; animation-delay: 0.8s;',
        'top: 44%; right: 6%; animation-delay: 1.5s;',
    ];
    $heroSpots = $products->unique('name')->take(3)->values();
  @endphp

  <main class="flex-1 -mt-20">
    <section class="relative hero-emerald-bg text-white pt-28 sm:pt-32 overflow-hidden flex flex-col justify-between min-h-[600px] lg:min-h-[660px]">
      <div class="absolute inset-0 w-full h-full z-0 pointer-events-none">
        <img src="{{ asset('asset/images/hero-ungkepan.jpg') }}" alt="Hidangan lauk ungkep Orca Daily siap saji" class="w-full h-full object-cover object-right">
      </div>

      <div class="absolute inset-0 w-full h-full z-[1] pointer-events-none hero-seamless-fade"></div>

      <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 pt-6 pb-10 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 ml-0 text-left flex flex-col gap-5">
          <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex items-center gap-2 w-fit bg-white/10 backdrop-blur-md border border-white/20 px-3.5 py-1.5 rounded-full">
              <span class="w-2 h-2 rounded-full bg-[#9AE66E]" aria-hidden="true"></span>
              <span class="font-label text-[11px] font-bold tracking-wider uppercase text-white">FRESH FROM THE FREEZER &bull; BATAM</span>
            </div>
            <a href="{{ route('promo.index') }}"
              class="md:hidden inline-flex items-center gap-1.5 bg-[#E65540] text-white px-3 py-1 rounded-full text-[11px] font-label font-bold shadow">
              <span>PROMO MINGGU INI &bull; Hemat s/d 35%</span>
            </a>
          </div>

          <h1 class="font-display hero-d2c-display text-white text-balance">
            Lauk Frozen Food Rumahan,
            <span class="text-[#9AE66E] underline decoration-[#9AE66E]/75 decoration-4 underline-offset-8">Praktis</span>
            Kapan Saja.
          </h1>

          <p class="font-body text-body-lg text-white/85 max-w-lg text-pretty">
            Bumbu rempah rumahan meresap sempurna dalam kemasan vakum higienis. Tinggal goreng atau panaskan 5 menit, lauk hangat siap tersaji di meja makan keluarga.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-1">
            <a href="{{ route('products.index') }}"
              class="inline-flex items-center justify-center gap-2 bg-[#E65540] hover:bg-[#d44834] text-white rounded-full px-6 py-3 font-headline text-title-md shadow-lg transition-colors">
              <span>Belanja Sekarang</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="{{ route('promo.index') }}"
              class="inline-flex items-center justify-center bg-[#0B3B24]/65 backdrop-blur-md border border-white/25 text-white hover:bg-white/15 rounded-full px-6 py-3 font-label text-label-lg transition-colors">
              Lihat Promo Hari Ini
            </a>
          </div>

          <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-5 mt-2 border-t border-white/15 max-w-lg">
            <div>
              <strong class="block font-headline text-2xl sm:text-3xl text-[#9AE66E] tabular-nums">30+</strong>
              <span class="font-label text-xs text-white/80">Menu Siap Masak</span>
            </div>
            <div>
              <strong class="block font-headline text-2xl sm:text-3xl text-[#9AE66E] tabular-nums">1.500+</strong>
              <span class="font-label text-xs text-white/80">Pelanggan Batam</span>
            </div>
            <div>
              <strong class="block font-headline text-xl sm:text-2xl leading-tight text-[#9AE66E]">Kirim Instan</strong>
              <span class="font-label text-xs text-white/80">Kurir Khusus Beku</span>
            </div>
          </div>
        </div>

        <div class="hidden md:block lg:col-span-6 relative min-h-[340px] lg:min-h-[440px]">
          <a href="{{ route('promo.index') }}"
            style="top: 20px; right: 24px;"
            class="absolute bg-[#E65540] hover:bg-[#d44834] text-white px-4 py-2 rounded-xl shadow-xl border border-white/25 text-center transition-colors">
            <span class="block font-label text-[10px] font-bold tracking-wider uppercase opacity-95">PROMO MINGGU INI</span>
            <span class="font-headline text-sm font-bold">Hemat s/d 35%</span>
          </a>

          @foreach ($heroSpots as $idx => $spot)
            <a href="{{ route('products.show', $spot->id) }}"
              style="{{ $spotPositions[$idx] ?? 'top: 30%; left: 15%;' }}"
              class="inline-flex items-center gap-2 absolute hero-hotspot text-white hover:border-[#9AE66E] px-3.5 py-1.5 text-xs font-label shadow-lg transition-colors">
              <span class="w-2 h-2 rounded-full bg-[#9AE66E] shrink-0" aria-hidden="true"></span>
              <span>{{ $spot->name }}, {{ $rupiah($spot->price) }}</span>
            </a>
          @endforeach

          <div style="bottom: 20px; right: 24px; width: 76px; height: 76px;"
            class="flex absolute rounded-full bg-[#B8F26B] text-[#0B3B24] shadow-xl items-center justify-center select-none pointer-events-none" aria-hidden="true">
            <svg viewBox="0 0 100 100" class="w-full h-full p-0.5 animate-spin-stamp">
              <defs>
                <path id="orcaStampPath" d="M 50,50 m -36,0 a 36,36 0 1,1 72,0 a 36,36 0 1,1 -72,0" />
              </defs>
              <text fill="currentColor" font-size="8.4" font-weight="800" letter-spacing="1.3">
                <textPath href="#orcaStampPath">ORCA 100% HALAL &bull; SIAP MASAK 5 MENIT &bull;</textPath>
              </text>
            </svg>
            <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
              style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;"
              class="absolute shadow-sm">
          </div>
        </div>
      </div>

      <div class="relative z-10">
        <div class="bg-[#09321E] border-t border-white/10 py-2.5 hero-marquee-wrap">
          <div class="animate-marquee hero-marquee-track gap-8 font-headline text-sm sm:text-base text-white/95">
            @for ($loopPass = 0; $loopPass < 2; $loopPass++)
              <span>Ayam Ungkep Lengkuas</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
              <span>Ceker Pedas Daun Jeruk</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
              <span>Hati Ampela Bumbu Kuning</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
              <span>Paru Sapi Rempah</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
              <span>Sambal Cumi Asin</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
              <span>Tempe &amp; Tahu Ungkep</span>
              <span class="text-[#9AE66E]" aria-hidden="true">&#10022;</span>
            @endfor
          </div>
        </div>

        <div class="w-full overflow-hidden leading-none bg-[#09321E]" aria-hidden="true">
          <svg viewBox="0 0 1440 44" class="w-full h-8 sm:h-10 text-surface" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,24 C360,48 720,0 1080,22 C1260,34 1380,26 1440,14 L1440,44 L0,44 Z"></path>
          </svg>
        </div>
      </div>
    </section>

    <!-- Kategori Pilihan -->
    @if ($categories->isNotEmpty())
      <section id="katalog" class="max-w-7xl mx-auto px-gutter-lg py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
          <div>
            <span class="font-label text-label-md text-primary uppercase tracking-wider">Kategori Pilihan</span>
            <h2 class="font-headline text-headline-lg text-on-surface mt-1">Pilih Lauk Favorit Hari Ini</h2>
          </div>
          <a href="{{ route('products.index') }}" class="font-label text-label-lg text-primary hover:underline inline-flex items-center gap-1">
            <span>Semua Menu</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-md">
          @foreach ($categories->take(6) as $cat)
            @php
              $sample = $products->firstWhere('category_name', $cat);
            @endphp
            <a href="{{ route('products.index', ['q' => $cat]) }}"
              class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-xl p-gutter-md flex flex-col items-center text-center gap-3 shadow-sm hover:-translate-y-1 transition-all duration-state-change">
              <div class="w-20 h-20 rounded-full overflow-hidden bg-surface-container-low border border-outline-variant">
                <img src="{{ $resolveImg($sample?->image) }}" alt="{{ $cat }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
              </div>
              <div>
                <h3 class="font-title text-title-md text-on-surface group-hover:text-primary">{{ $cat }}</h3>
                <span class="font-label text-label-sm text-on-surface-variant">{{ $products->where('category_name', $cat)->count() }} menu</span>
              </div>
            </a>
          @endforeach
        </div>
      </section>
    @endif

    <!-- Blok Eksklusif Flash Sale -->
    @include('partials.flash-sale-exclusive', ['withTopWave' => true])

    <!-- Menu Pilihan & Terlaris (Dinamis dari products) -->
    <section id="menu-pilihan" class="max-w-7xl mx-auto px-gutter-lg py-section">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
        <div>
          <span class="font-label text-label-md text-primary uppercase tracking-wider">Menu Pilihan</span>
          <h2 class="font-headline text-headline-lg text-on-surface mt-1">Lauk &amp; Frozen Food Terlaris</h2>
        </div>
        <a href="{{ route('products.index') }}" class="font-label text-label-lg text-primary hover:underline inline-flex items-center gap-1">
          <span>Lihat Katalog Lengkap</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      @if ($products->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center text-on-surface-variant">
          Belum ada produk di katalog saat ini.
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
          @foreach ($products->take(8) as $product)
            @php
              $img = $resolveImg($product->image ?? null);
              $focusCls = $sambalFocusClass($product->image ?? '');
            @endphp
            <article class="group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-surface-enter flex flex-col">
              <a href="{{ route('products.show', $product->id) }}" class="orca-product-media">
                <img src="{{ $img }}" alt="{{ $product->name }}" loading="lazy"
                  class="orca-product-img {{ $focusCls }}">
                <span class="absolute top-3 left-3 bg-surface-container-lowest/95 text-primary px-2.5 py-1 rounded-full font-label text-label-sm border border-outline-variant shadow-sm">
                  {{ ucfirst($product->category_name ?? 'Menu') }}
                </span>
                @if (($product->stock ?? 1) <= 0)
                  <span class="absolute top-3 right-3 bg-error text-on-error px-2.5 py-1 rounded-full font-label text-label-sm shadow-sm">Habis</span>
                @endif
              </a>
              <div class="p-gutter-md flex flex-col gap-1.5 flex-1">
                <h3 class="font-title text-title-md text-on-surface line-clamp-1">
                  <a href="{{ route('products.show', $product->id) }}" class="hover:text-primary">{{ $product->name }}</a>
                </h3>
                <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                  {{ $product->description ?? 'Lauk siap masak praktis untuk stok harian keluarga.' }}
                </p>
                <div class="mt-auto pt-gutter-sm flex items-center justify-between gap-2">
                  <span class="font-headline text-title-lg text-primary tabular-nums">{{ $rupiah($product->price) }}</span>
                  @unless ($isAdmin)
                    <button type="button"
                      data-add-to-cart data-id="prod-{{ $product->id }}" data-name="{{ $product->name }}"
                      data-price="{{ (float) $product->price }}" data-img="{{ $img }}"
                      @disabled(($product->stock ?? 1) <= 0)
                      class="shrink-0 bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-50 rounded-full px-gutter-md py-2 min-h-10 font-label text-label-md transition-colors">
                      {{ ($product->stock ?? 1) <= 0 ? 'Habis' : '+ Keranjang' }}
                    </button>
                  @endunless
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <!-- Testimoni Pelanggan (Featured Reviews) -->
    @include('partials.testimonials')

    <!-- Info Lacak Pesanan & Konfirmasi Bayar -->
    @unless ($isAdmin)
    <section class="max-w-7xl mx-auto px-gutter-lg pb-section">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <div id="lacak" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-3 scroll-mt-24">
          <div class="w-11 h-11 rounded-xl bg-primary-container text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">local_shipping</span>
          </div>
          <h2 class="font-headline text-headline-md text-on-surface">Lacak Pesanan Batam</h2>
          <p class="font-body text-body-md text-on-surface-variant">
            Pesanan dikirim dengan kemasan aman menjaga suhu beku untuk seluruh area Batam Center, Nagoya, Tiban, dan sekitarnya.
          </p>
          <a href="{{ route('orders.track') }}" class="font-label text-label-lg text-primary hover:underline inline-flex items-center gap-1 mt-auto">
            <span>Lacak Pesanan Saya</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div id="konfirmasi" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-3 scroll-mt-24">
          <div class="w-11 h-11 rounded-xl bg-primary-container text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">payments</span>
          </div>
          <h2 class="font-headline text-headline-md text-on-surface">Konfirmasi Pembayaran</h2>
          <p class="font-body text-body-md text-on-surface-variant">
            Mendukung pembayaran QRIS, Transfer BCA, dan Mandiri. Jangan lupa gunakan kode voucher dari halaman Promo &amp; Deals sebelum checkout.
          </p>
          <a href="{{ route('payment.confirm') }}" class="font-label text-label-lg text-primary hover:underline inline-flex items-center gap-1 mt-auto">
            <span>Unggah Bukti Transfer</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </div>
    </section>
    @endunless
  </main>
@endsection
