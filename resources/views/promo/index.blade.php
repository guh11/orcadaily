@extends('layouts.app')

@section('title', 'Promo & Voucher')
@section('description', 'Flash sale, deal of the day, promo spesial, dan kode voucher aktif Orca Daily Batam.')

@section('content')
  @php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
  @endphp

  <main class="flex-1 -mt-16">
    <!-- Page Header + Section Pills -->
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-gutter-lg border-b border-on-primary-dark/15">
      <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
        <div>
          <span class="font-label text-label-md text-lime-fresh uppercase tracking-wider">Penawaran Terbatas</span>
          <h1 class="font-display hero-d2c-display text-on-primary-dark mt-1">Promo Spesial &amp; Voucher</h1>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <a href="#flash-sale" class="inline-flex items-center gap-gutter-xs bg-promo-accent text-on-promo-accent px-gutter-md py-gutter-sm rounded-full font-label text-label-md">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">bolt</span>
            <span>Flash Sale</span>
          </a>
          <a href="#deal-of-the-day" class="inline-flex items-center gap-gutter-xs bg-surface-container-lowest/10 border border-on-primary-dark/25 text-on-primary-dark hover:bg-surface-container-lowest/20 px-gutter-md py-gutter-sm rounded-full font-label text-label-md">
            <span class="material-symbols-outlined text-label-lg text-lime-fresh" aria-hidden="true">local_fire_department</span>
            <span>Deal of the Day</span>
          </a>
          <a href="#promo-spesial" class="inline-flex items-center gap-gutter-xs bg-surface-container-lowest/10 border border-on-primary-dark/25 text-on-primary-dark hover:bg-surface-container-lowest/20 px-gutter-md py-gutter-sm rounded-full font-label text-label-md">
            <span class="material-symbols-outlined text-label-lg text-frost-mint" aria-hidden="true">sell</span>
            <span>Promo Spesial</span>
          </a>
          <a href="#kode-voucher" class="inline-flex items-center gap-gutter-xs bg-surface-container-lowest/10 border border-on-primary-dark/25 text-on-primary-dark hover:bg-surface-container-lowest/20 px-gutter-md py-gutter-sm rounded-full font-label text-label-md">
            <span class="material-symbols-outlined text-label-lg text-frost-mint" aria-hidden="true">confirmation_number</span>
            <span>Kode Voucher</span>
          </a>
        </div>
      </div>
    </section>

    <!-- Blok Flash Sale Eksklusif -->
    @include('partials.flash-sale-exclusive', ['showEmpty' => true])

    <!-- Deal of the Day -->
    <section id="deal-of-the-day" class="max-w-7xl mx-auto px-gutter-lg py-gutter-xl scroll-mt-24">
      <div class="mb-gutter-lg">
        <span class="font-label text-label-md text-primary uppercase tracking-wider">Penawaran Harian</span>
        <h2 class="font-headline text-headline-lg text-on-surface">Deal of the Day</h2>
      </div>

      @if ($deals->isEmpty())
        <div class="bg-surface-container-lowest border border-dashed border-primary/30 rounded-xl p-8 text-center text-on-surface-variant">
          Belum ada deal hari ini. Cek lagi besok ya.
        </div>
      @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
          @foreach ($deals as $deal)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg shadow-sm grid grid-cols-1 sm:grid-cols-12 gap-gutter-lg items-center h-full">
              <div class="sm:col-span-5 relative">
                <a href="{{ route('products.show', $deal->product->id) }}" class="block">
                  <img src="{{ $deal->product->image_url }}" alt="{{ $deal->product->name }}" class="w-full aspect-square object-cover rounded-lg">
                </a>
                <span class="absolute top-gutter-sm left-gutter-sm bg-promo-accent text-on-promo-accent px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm">
                  Hemat {{ $deal->discount_percent }}%
                </span>
              </div>
              <div class="sm:col-span-7 flex flex-col gap-gutter-sm h-full">
                <span class="font-label text-label-sm bg-frost-mint text-on-frost-mint px-gutter-sm py-gutter-xs rounded-full w-fit">Deal Hari Ini</span>
                <h3 class="font-headline text-headline-md text-on-surface">
                  <a href="{{ route('products.show', $deal->product->id) }}" class="hover:text-primary">{{ $deal->product->name }}</a>
                </h3>
                <p class="font-body text-body-md text-on-surface-variant flex-1">
                  {{ \Illuminate\Support\Str::limit($deal->product->description ?? $deal->title, 110) }}
                </p>
                <div class="flex items-baseline gap-gutter-sm">
                  <span class="font-headline text-headline-md text-primary tabular-nums">{{ $rupiah($deal->promo_price) }}</span>
                  <span class="font-body text-body-md text-on-surface-variant line-through tabular-nums">{{ $rupiah($deal->original_price) }}</span>
                </div>
                <span class="font-label text-label-sm text-on-surface-variant">
                  Berlaku hingga {{ $deal->end_date->locale('id')->translatedFormat('d M Y, H:i') }} WIB &bull; Sisa {{ $deal->remaining_stock }} pcs
                </span>
                @unless ($isAdmin)
                  <button type="button"
                    data-add-to-cart data-id="promo-{{ $deal->id }}" data-name="{{ $deal->product->name }}"
                    data-price="{{ $deal->promo_price }}" data-img="{{ $deal->product->image_url }}"
                    class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-lg py-gutter-sm min-h-11 font-label text-label-lg w-full transition-colors">
                    + Keranjang Deal
                  </button>
                @endunless
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <!-- Promo Spesial -->
    <section id="promo-spesial" class="max-w-7xl mx-auto px-gutter-lg pb-gutter-xl scroll-mt-24">
      <div class="mb-gutter-lg">
        <span class="font-label text-label-md text-primary uppercase tracking-wider">Pilihan Hemat</span>
        <h2 class="font-headline text-headline-lg text-on-surface">Promo Spesial Minggu Ini</h2>
      </div>

      @if ($specials->isEmpty())
        <div class="bg-surface-container-lowest border border-dashed border-primary/30 rounded-xl p-8 text-center text-on-surface-variant">
          Belum ada promo spesial yang aktif saat ini.
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
          @foreach ($specials as $promo)
            <article class="group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-surface-enter flex flex-col">
              <div class="aspect-square overflow-hidden bg-surface-container-low relative">
                <a href="{{ route('products.show', $promo->product->id) }}" class="block w-full h-full">
                  <img src="{{ $promo->product->image_url }}" alt="{{ $promo->product->name }}" loading="lazy" class="orca-product-img">
                </a>
                <span class="absolute top-3 left-3 bg-primary text-on-primary px-3 py-1 rounded-full font-label text-label-sm">
                  Hemat {{ $promo->discount_percent }}%
                </span>
              </div>
              <div class="p-gutter-md flex flex-col gap-2 flex-1">
                <span class="font-label text-label-sm text-primary uppercase">{{ $promo->product->category_name }}</span>
                <h3 class="font-title text-title-md text-on-surface line-clamp-2">
                  <a href="{{ route('products.show', $promo->product->id) }}" class="hover:text-primary">{{ $promo->product->name }}</a>
                </h3>
                <div class="flex items-baseline gap-2">
                  <span class="font-headline text-title-lg text-primary tabular-nums">{{ $rupiah($promo->promo_price) }}</span>
                  <span class="font-body text-body-md text-on-surface-variant line-through tabular-nums">{{ $rupiah($promo->original_price) }}</span>
                </div>
                <div class="mt-auto pt-3 grid {{ $isAdmin ? 'grid-cols-1' : 'grid-cols-2' }} gap-2">
                  <a href="{{ route('products.show', $promo->product->id) }}"
                    class="inline-flex items-center justify-center border border-outline-variant hover:border-primary hover:text-primary rounded-full py-2 min-h-10 font-label text-label-md text-on-surface transition-colors">
                    Detail
                  </a>
                  @unless ($isAdmin)
                    <button type="button"
                      data-add-to-cart data-id="promo-{{ $promo->id }}" data-name="{{ $promo->product->name }}"
                      data-price="{{ $promo->promo_price }}" data-img="{{ $promo->product->image_url }}"
                      class="bg-primary text-on-primary hover:bg-primary-dark rounded-full py-2 min-h-10 font-label text-label-md transition-colors">
                      + Keranjang
                    </button>
                  @endunless
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <!-- Daftar Kode Voucher Aktif (Ticket Coupons) -->
    <section id="kode-voucher" class="max-w-7xl mx-auto px-gutter-lg pb-section scroll-mt-24">
      <div class="mb-gutter-lg">
        <span class="font-label text-label-md text-primary uppercase tracking-wider">Kupon Diskon</span>
        <h2 class="font-headline text-headline-lg text-on-surface">Daftar Kode Voucher Aktif</h2>
      </div>

      @if ($vouchers->isEmpty())
        <div class="bg-surface-container-lowest border border-dashed border-primary/30 rounded-xl p-8 text-center text-on-surface-variant">
          Belum ada voucher aktif saat ini.
        </div>
      @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
          @foreach ($vouchers as $voucher)
            <article class="relative bg-surface-container-lowest rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-md border-2 border-dashed border-primary/30">
              <div class="hidden sm:block absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-surface border-r border-primary/30" aria-hidden="true"></div>
              <div class="hidden sm:block absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-surface border-l border-primary/30" aria-hidden="true"></div>

              <span class="font-label text-label-sm bg-frost-mint text-on-frost-mint px-gutter-sm py-gutter-xs rounded-full w-fit">
                {{ $voucher->discount_type === 'percentage' ? 'Voucher Belanja' : 'Potongan Langsung' }}
              </span>

              <div>
                <h3 class="font-display text-headline-md text-primary tabular-nums">{{ $voucher->label }}</h3>
                <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs">{{ $voucher->description }}</p>
                <p class="font-label text-label-sm text-on-surface-variant mt-gutter-xs">
                  @if ($voucher->min_purchase > 0)Min. belanja {{ $rupiah($voucher->min_purchase) }} &bull; @endif
                  @if ($voucher->max_discount)Maks. {{ $rupiah($voucher->max_discount) }} &bull; @endif
                  Berlaku s/d {{ $voucher->valid_until->locale('id')->translatedFormat('d M Y') }} &bull; Sisa {{ $voucher->remaining_quota }} kuota
                </p>
              </div>

              <div class="mt-auto flex items-center justify-between gap-gutter-sm bg-surface-container-low rounded-lg p-gutter-sm border border-outline-variant">
                <span class="font-mono text-mono-md text-primary select-all break-all">{{ $voucher->code }}</span>
                <button type="button" data-copy-voucher="{{ $voucher->code }}"
                  class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-md py-gutter-xs font-label text-label-md transition-colors duration-state-change shrink-0">
                  <span data-copy-label>Salin Kode</span>
                </button>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>
  </main>
@endsection
