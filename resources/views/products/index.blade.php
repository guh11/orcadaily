@extends('layouts.app')

@section('title', 'Katalog Menu')
@section('description', 'Jelajahi katalog lengkap lauk ungkep, frozen food, dan sambal rumahan Orca Daily Batam.')

@section('content')
  @php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
  @endphp

  <main class="flex-1 -mt-16">
    {{-- Header & Pencarian Katalog --}}
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-gutter-xl">
      <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
        <div>
          <span class="font-label text-label-md text-lime-fresh uppercase tracking-wider">Katalog Resmi</span>
          <h1 class="font-display hero-d2c-display text-on-primary-dark mt-1">Katalog Menu Orca Daily</h1>
          <p class="font-body text-body-lg text-frost-mint mt-2 max-w-2xl">
            Pilih lauk beku dan sambal siap santap favoritmu. Segar, higienis, dan praktis disimpan di freezer.
          </p>
        </div>

        <form id="catalog-search-form" action="{{ route('products.index') }}" method="GET"
          class="w-full lg:w-[420px] flex items-center gap-2 bg-surface-container-lowest rounded-full px-3.5 py-1.5 shadow-lg border border-white/15">
          <span class="material-symbols-outlined text-title-md text-primary shrink-0" aria-hidden="true">search</span>
          <label for="catalog-q" class="sr-only">Cari menu di katalog</label>
          <input id="catalog-q" type="text" name="q" value="{{ $search ?? '' }}" autocomplete="off"
            placeholder="Ketik nama menu atau kategori..."
            class="flex-1 border-0 bg-transparent px-1 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:ring-0 focus:outline-none">
          <span id="catalog-q-spinner" class="hidden w-4 h-4 rounded-full border-2 border-primary/30 border-t-primary animate-spin shrink-0" aria-hidden="true"></span>
          <button type="button" id="catalog-q-clear" aria-label="Bersihkan pencarian"
            class="{{ empty($search) ? 'hidden' : '' }} w-7 h-7 rounded-full bg-surface-container-low text-on-surface-variant hover:text-on-surface flex items-center justify-center shrink-0 transition-colors">
            <i class="bi bi-x-lg text-xs" aria-hidden="true"></i>
          </button>
        </form>
      </div>
    </section>

    {{-- Filter Kategori & Daftar Produk Katalog --}}
    <section class="max-w-7xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
      <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter kategori produk">
        <button type="button" data-cat-filter="all"
          class="cat-pill bg-primary text-on-primary px-4 py-2 min-h-10 rounded-full font-label text-label-md transition-colors">
          Semua Menu (<span id="catalog-total-count">{{ $products->count() }}</span>)
        </button>
        @foreach ($categories as $category)
          <button type="button" data-cat-filter="{{ \Illuminate\Support\Str::slug($category) }}"
            class="cat-pill bg-surface-container-lowest border border-outline-variant text-on-surface hover:border-primary hover:text-primary px-4 py-2 min-h-10 rounded-full font-label text-label-md transition-colors">
            {{ ucfirst($category) }}
          </button>
        @endforeach
      </div>

      <div id="catalog-results-container" data-total-count="{{ $products->count() }}" class="flex flex-col gap-gutter-md">
        @if (! empty($search))
          <div class="flex items-center justify-between flex-wrap gap-2 bg-surface-container-low/70 border border-primary/15 rounded-xl px-4 py-2.5 font-body text-body-md text-on-surface-variant">
            <span>Menampilkan <strong>{{ $products->count() }}</strong> menu untuk kata kunci <strong class="text-on-surface">&ldquo;{{ $search }}&rdquo;</strong></span>
            <a href="{{ route('products.index') }}" data-catalog-reset class="font-label text-label-md text-primary hover:underline">Reset Pencarian</a>
          </div>
        @endif

        @if ($products->isEmpty())
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3">
            <span class="material-symbols-outlined text-4xl text-primary/40" aria-hidden="true">search_off</span>
            <p class="font-body text-body-lg text-on-surface-variant">Tidak ada menu yang sesuai dengan pencarianmu.</p>
            <a href="{{ route('products.index') }}" data-catalog-reset class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-6 py-2.5 font-label text-label-md transition-colors">
              Lihat Semua Menu
            </a>
          </div>
        @else
          <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            @foreach ($products as $product)
              @php
                $categoryLabel = ucfirst(trim($product->category_name ?? 'Umum'));
              @endphp
              <article data-cat-item="{{ \Illuminate\Support\Str::slug($categoryLabel) }}"
                class="group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-surface-enter flex flex-col">
                <a href="{{ route('products.show', $product->id) }}" class="orca-product-media">
                  <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                    class="orca-product-img {{ $product->image_focus_class }}">
                  <span class="absolute top-3 left-3 bg-surface-container-lowest/95 text-primary px-2.5 py-1 rounded-full font-label text-label-sm border border-outline-variant shadow-sm">
                    {{ $categoryLabel }}
                  </span>
                  @if ($product->stock <= 0)
                    <span class="absolute top-3 right-3 bg-error text-on-error px-2.5 py-1 rounded-full font-label text-label-sm shadow-sm">Habis</span>
                  @elseif ($product->stock <= 5)
                    <span class="absolute top-3 right-3 bg-promo-accent text-on-promo-accent px-2.5 py-1 rounded-full font-label text-label-sm shadow-sm">Sisa {{ $product->stock }}</span>
                  @endif
                </a>

                <div class="p-gutter-md flex flex-col gap-1.5 flex-1">
                  <h2 class="font-title text-title-md text-on-surface line-clamp-1">
                    <a href="{{ route('products.show', $product->id) }}" class="hover:text-primary transition-colors">{{ $product->name }}</a>
                  </h2>
                  <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                    {{ $product->description ?? 'Lauk siap masak praktis dari Orca Daily.' }}
                  </p>

                  <div class="mt-auto pt-2 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-headline text-title-lg text-primary tabular-nums">{{ $rupiah($product->price) }}</span>
                      <span class="font-label text-label-sm text-on-surface-variant tabular-nums">
                        {{ $product->weight_gram ?? 0 }}gr &bull; Stok {{ $product->stock }}
                      </span>
                    </div>

                    <div class="grid {{ $isAdmin ? 'grid-cols-1' : 'grid-cols-2' }} gap-2">
                      <a href="{{ route('products.show', $product->id) }}"
                        class="inline-flex items-center justify-center border border-outline-variant hover:border-primary text-on-surface hover:text-primary rounded-full px-3 py-2 min-h-10 font-label text-label-md transition-colors">
                        Detail
                      </a>
                      @unless ($isAdmin)
                        <button type="button"
                          data-add-to-cart data-id="prod-{{ $product->id }}" data-name="{{ $product->name }}"
                          data-price="{{ (float) $product->price }}" data-img="{{ $product->image_url }}"
                          @disabled($product->stock <= 0)
                          class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-50 rounded-full px-3 py-2 min-h-10 font-label text-label-md transition-colors">
                          {{ $product->stock <= 0 ? 'Habis' : '+ Keranjang' }}
                        </button>
                      @endunless
                    </div>
                  </div>
                </div>
              </article>
            @endforeach
          </div>

          <div id="catalog-cat-empty" class="hidden bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center text-on-surface-variant">
            Tidak ada produk pada kategori ini untuk kata kunci pencarian tersebut.
          </div>
        @endif
      </div>
    </section>
  </main>
@endsection
