@php
  $isAdmin = auth()->check() && auth()->user()->isAdmin();
  $rupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

@if ($featuredSale)
  @php
    $hero = $featuredSale;
    $heroProduct = $hero->product;
  @endphp
  <section id="flash-sale" class="relative w-full bg-primary-dark flash-bg-radial text-on-primary-dark overflow-hidden flex flex-col justify-between" aria-labelledby="flash-title">
    <div class="absolute inset-0 flash-grid-pattern pointer-events-none" aria-hidden="true"></div>

    @if (! empty($withTopWave))
      <div class="w-full overflow-hidden leading-none relative z-10 rotate-180" aria-hidden="true">
        <svg viewBox="0 0 1440 56" class="w-full h-10 sm:h-12 text-surface" preserveAspectRatio="none" fill="currentColor">
          <path d="M0,32 C320,64 620,0 960,28 C1200,48 1340,38 1440,20 L1440,56 L0,56 Z"></path>
        </svg>
      </div>
    @endif

    <div class="relative z-10 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center" data-promo-scope>
      <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
        <div class="inline-flex items-center gap-gutter-sm w-fit bg-surface-container-lowest/10 backdrop-blur-md border border-on-primary-dark/25 px-gutter-md py-gutter-xs rounded-full">
          <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-promo-accent opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-promo-accent"></span>
          </span>
          <span class="material-symbols-outlined text-label-lg text-lime-fresh" aria-hidden="true">bolt</span>
          <span class="font-label text-label-md text-on-primary-dark tracking-wide">FLASH SALE EKSKLUSIF</span>
        </div>

        <h2 id="flash-title" class="font-display flash-title-display text-on-primary-dark text-balance">
          <a href="{{ route('products.show', $heroProduct->id) }}" class="hover:text-lime-fresh transition-colors">{{ $heroProduct->name }}</a>
        </h2>

        @if ($hero->reviews_count)
          <div class="flex items-center gap-2 text-frost-mint font-label text-label-md">
            <span class="text-lime-fresh">&#9733;</span>
            <span>{{ number_format($hero->reviews_avg_rating, 1) }} ({{ $hero->reviews_count }} ulasan)</span>
          </div>
        @endif

        <div class="flex flex-wrap items-baseline gap-gutter-lg">
          <span class="font-display flash-price-display text-lime-fresh tabular-nums">{{ $rupiah($hero->promo_price) }}</span>
          <div class="flex flex-col">
            <span class="font-label text-label-sm text-frost-mint">Harga Normal</span>
            <span class="font-headline text-headline-md text-on-primary-dark/80 line-through tabular-nums">{{ $rupiah($hero->original_price) }}</span>
          </div>
        </div>

        <div class="grid grid-cols-4 gap-gutter-sm max-w-md" role="timer" aria-label="Batas waktu flash sale"
          data-promo-countdown data-end="{{ $hero->end_date->timestamp * 1000 }}" data-now="{{ now()->timestamp * 1000 }}">
          <div class="bg-surface-container-lowest/10 backdrop-blur-md border border-on-primary-dark/25 rounded-md py-gutter-md px-gutter-sm text-center">
            <p data-cd="days" class="font-mono text-headline-lg text-on-primary-dark tabular-nums">00</p>
            <p class="font-label text-label-sm text-frost-mint mt-gutter-xs">HARI</p>
          </div>
          <div class="bg-surface-container-lowest/10 backdrop-blur-md border border-on-primary-dark/25 rounded-md py-gutter-md px-gutter-sm text-center">
            <p data-cd="hours" class="font-mono text-headline-lg text-on-primary-dark tabular-nums">00</p>
            <p class="font-label text-label-sm text-frost-mint mt-gutter-xs">JAM</p>
          </div>
          <div class="bg-surface-container-lowest/10 backdrop-blur-md border border-on-primary-dark/25 rounded-md py-gutter-md px-gutter-sm text-center">
            <p data-cd="minutes" class="font-mono text-headline-lg text-on-primary-dark tabular-nums">00</p>
            <p class="font-label text-label-sm text-frost-mint mt-gutter-xs">MENIT</p>
          </div>
          <div class="bg-surface-container-lowest/10 backdrop-blur-md border border-on-primary-dark/25 rounded-md py-gutter-md px-gutter-sm text-center">
            <p data-cd="seconds" class="font-mono text-headline-lg text-lime-fresh tabular-nums">00</p>
            <p class="font-label text-label-sm text-frost-mint mt-gutter-xs">DETIK</p>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs max-w-md">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary-dark tabular-nums">
              <span class="material-symbols-outlined text-title-md text-promo-accent" aria-hidden="true">local_fire_department</span>
              <span>{{ $hero->sold_count }} terjual &bull; tersisa {{ $hero->remaining_stock }} pcs</span>
            </span>
            @if ($hero->remaining_stock <= 10)
              <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm bg-promo-accent text-on-promo-accent px-gutter-sm py-gutter-xs rounded-full">
                <span>Hampir Habis!</span>
              </span>
            @endif
          </div>
          @if ($hero->flash_stock)
            <div class="w-full flash-stock-track bg-primary rounded-full overflow-hidden border border-on-primary-dark/15"
              role="progressbar" aria-valuenow="{{ $hero->sold_percent }}" aria-valuemin="0" aria-valuemax="100">
              <div class="h-full flash-stock-fill rounded-full" style="width: {{ $hero->sold_percent }}%"></div>
            </div>
          @endif
        </div>

        <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
          @unless ($isAdmin)
            <button type="button"
              data-add-to-cart data-id="promo-{{ $hero->id }}" data-name="{{ $heroProduct->name }}"
              data-price="{{ $hero->promo_price }}" data-img="{{ $heroProduct->image_url }}"
              class="flash-cta-glow inline-flex items-center justify-center gap-gutter-sm bg-promo-accent text-on-promo-accent hover:opacity-95 rounded-full px-gutter-xl py-gutter-md min-h-14 w-full sm:w-fit transition-opacity">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">flash_on</span>
              <span class="font-headline text-title-lg tabular-nums">Beli Sekarang &bull; {{ $rupiah($hero->promo_price) }}</span>
            </button>
          @endunless
          <span class="font-label text-label-sm text-frost-mint">Berlaku hingga {{ $hero->end_date->locale('id')->translatedFormat('d M Y, H:i') }} WIB</span>
        </div>
      </div>

      <div class="lg:col-span-6 relative flex flex-col items-center justify-center gap-6 py-gutter-lg">
        <div class="relative flex items-center justify-center">
          <div class="absolute w-72 h-72 sm:w-[430px] sm:h-[430px] rounded-full border-2 border-dashed border-lime-fresh/35 animate-spin-stamp pointer-events-none" aria-hidden="true"></div>
          <div class="relative w-64 h-64 sm:w-[390px] sm:h-[390px] animate-flash-float">
            <a href="{{ route('products.show', $heroProduct->id) }}" class="block w-full h-full rounded-full overflow-hidden border-4 border-surface-container-lowest shadow-2xl bg-primary">
              <img src="{{ $heroProduct->image_url }}" alt="{{ $heroProduct->name }}" class="w-full h-full object-cover scale-105">
            </a>
            <div class="absolute -top-2 right-0 sm:top-4 sm:-right-2 bg-promo-accent text-on-promo-accent px-gutter-lg py-gutter-md rounded-xl border-4 border-surface-container-lowest shadow-2xl flex flex-col items-center">
              <span class="font-display text-headline-lg leading-none tabular-nums">-{{ $hero->discount_percent }}%</span>
              <span class="font-label text-label-sm">HARI INI</span>
            </div>
          </div>
        </div>

        @if ($otherSales->isNotEmpty())
          <div class="w-full max-w-lg grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
            @foreach ($otherSales as $sale)
              <article class="bg-surface-container-lowest/10 border border-on-primary-dark/20 rounded-xl p-3 flex sm:flex-col items-center sm:items-start gap-3">
                <a href="{{ route('products.show', $sale->product->id) }}" class="shrink-0">
                  <img src="{{ $sale->product->image_url }}" alt="{{ $sale->product->name }}" class="w-14 h-14 sm:w-full sm:h-24 rounded-lg object-cover">
                </a>
                <div class="flex-1 min-w-0 w-full">
                  <div class="flex items-center justify-between gap-1">
                    <span class="bg-promo-accent text-on-promo-accent px-2 py-0.5 rounded-full font-label text-label-sm">-{{ $sale->discount_percent }}%</span>
                    <span class="font-label text-label-sm text-frost-mint">Sisa {{ $sale->remaining_stock }}</span>
                  </div>
                  <h3 class="font-title text-label-lg text-on-primary-dark truncate mt-1">
                    <a href="{{ route('products.show', $sale->product->id) }}" class="hover:text-lime-fresh">{{ $sale->product->name }}</a>
                  </h3>
                  <div class="flex items-baseline justify-between gap-2 mt-1">
                    <span class="font-label text-label-lg text-lime-fresh tabular-nums">{{ $rupiah($sale->promo_price) }}</span>
                    @unless ($isAdmin)
                      <button type="button"
                        data-add-to-cart data-id="promo-{{ $sale->id }}" data-name="{{ $sale->product->name }}"
                        data-price="{{ $sale->promo_price }}" data-img="{{ $sale->product->image_url }}"
                        class="bg-lime-fresh text-on-lime-fresh px-2.5 py-1 rounded-full font-label text-label-sm hover:opacity-90">
                        + Beli
                      </button>
                    @endunless
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <div class="w-full overflow-hidden leading-none relative z-10" aria-hidden="true">
      <svg viewBox="0 0 1440 56" class="w-full h-10 sm:h-12 text-surface" preserveAspectRatio="none" fill="currentColor">
        <path d="M0,32 C320,64 620,0 960,28 C1200,48 1340,38 1440,20 L1440,56 L0,56 Z"></path>
      </svg>
    </div>
  </section>
@elseif (! empty($showEmpty))
  <section id="flash-sale" class="max-w-7xl mx-auto px-gutter-lg py-gutter-xl">
    <div class="bg-surface-container-lowest border border-dashed border-primary/30 rounded-xl p-8 text-center text-on-surface-variant">
      Belum ada flash sale yang berlangsung. Pantau terus, penawaran baru segera hadir.
    </div>
  </section>
@endif
