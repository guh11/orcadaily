@extends('layouts.app')

@section('title', 'Katalog Menu')
@section('description', 'Jelajahi katalog lengkap lauk ungkep, frozen food, dan sambal rumahan Orca Daily Batam.')

@section('content')
  @php
    $categories = $products->pluck('category_name')->filter()->unique()->values();
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
  @endphp

  <main class="flex-1 -mt-16">
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-gutter-xl">
      <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
        <div>
          <span class="font-label text-label-md text-lime-fresh uppercase tracking-wider">Katalog Resmi</span>
          <h1 class="font-display hero-d2c-display text-on-primary-dark mt-1">Katalog Menu Orca Daily</h1>
          <p class="font-body text-body-lg text-frost-mint mt-2 max-w-2xl">
            Pilih lauk beku dan sambal siap santap favoritmu. Segar, higienis, dan praktis disimpan di freezer.
          </p>
        </div>

        <form action="{{ route('products.index') }}" method="GET" class="w-full lg:w-96 flex items-center gap-2 bg-surface-container-lowest rounded-full p-1.5 shadow-lg">
          <label for="catalog-q" class="sr-only">Cari menu</label>
          <input id="catalog-q" type="search" name="q" value="{{ $q ?? request('q') }}" placeholder="Cari nama menu atau kategori..."
            class="flex-1 border-0 bg-transparent px-4 py-2 font-body text-body-md text-on-surface focus:ring-0">
          <button type="submit" class="bg-primary text-on-primary hover:bg-primary-dark rounded-full px-5 py-2 font-label text-label-md transition-colors">
            Cari
          </button>
        </form>
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter kategori produk">
          <button type="button" data-cat-filter="all"
            class="cat-pill bg-primary text-on-primary px-4 py-2 rounded-full font-label text-label-md transition-colors">
            Semua Menu ({{ $products->count() }})
          </button>
          @foreach ($categories as $cat)
            <button type="button" data-cat-filter="{{ \Illuminate\Support\Str::slug($cat) }}"
              class="cat-pill bg-surface-container-lowest border border-outline-variant text-on-surface hover:border-primary px-4 py-2 rounded-full font-label text-label-md transition-colors">
              {{ $cat }}
            </button>
          @endforeach
        </div>

        @if (! empty($q))
          <div class="flex items-center gap-2 font-body text-body-md text-on-surface-variant">
            <span>Hasil untuk: <strong class="text-on-surface">&ldquo;{{ $q }}&rdquo;</strong></span>
            <a href="{{ route('products.index') }}" class="font-label text-label-md text-primary hover:underline">Reset</a>
          </div>
        @endif
      </div>

      @if ($products->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-4xl text-primary/40" aria-hidden="true">search_off</span>
          <p class="font-body text-body-lg text-on-surface-variant">Tidak ada menu yang sesuai dengan pencarianmu.</p>
          <a href="{{ route('products.index') }}" class="bg-primary text-on-primary rounded-full px-6 py-2.5 font-label text-label-md">Lihat Semua Menu</a>
        </div>
      @else
        <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
          @foreach ($products as $product)
            @php
              $catSlug = \Illuminate\Support\Str::slug($product->category_name ?? 'umum');
            @endphp
            <article data-cat-item="{{ $catSlug }}"
              class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-surface-enter flex flex-col">
              <a href="{{ route('products.show', $product->id) }}" class="aspect-square overflow-hidden bg-surface-container-low relative block">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                <span class="absolute top-3 left-3 bg-surface-container-lowest/95 text-primary px-2.5 py-1 rounded-full font-label text-label-sm border border-outline-variant">
                  {{ $product->category_name ?? 'Umum' }}
                </span>
                @if ($product->stock <= 0)
                  <span class="absolute top-3 right-3 bg-error text-on-error px-2.5 py-1 rounded-full font-label text-label-sm">Habis</span>
                @elseif ($product->stock <= 5)
                  <span class="absolute top-3 right-3 bg-promo-accent text-on-promo-accent px-2.5 py-1 rounded-full font-label text-label-sm">Sisa {{ $product->stock }}</span>
                @endif
              </a>

              <div class="p-gutter-md flex flex-col gap-gutter-xs flex-1">
                <h2 class="font-title text-title-md text-on-surface">
                  <a href="{{ route('products.show', $product->id) }}" class="hover:text-primary">{{ $product->name }}</a>
                </h2>
                <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                  {{ $product->description ?? 'Lauk siap masak praktis dari Orca Daily.' }}
                </p>
                <span class="font-label text-label-sm text-on-surface-variant">
                  Berat: {{ $product->weight_gram ?? 0 }}gr &bull; Stok: {{ $product->stock }}
                </span>

                <div class="mt-auto pt-gutter-sm flex items-center justify-between gap-2">
                  <span class="font-headline text-title-lg text-primary tabular-nums">{{ $rupiah($product->price) }}</span>
                  <div class="flex items-center gap-1.5">
                    <a href="{{ route('products.show', $product->id) }}"
                      class="border border-outline-variant hover:border-primary text-on-surface rounded-full px-3 py-2 font-label text-label-sm transition-colors">
                      Detail
                    </a>
                    <button type="button"
                      data-add-to-cart data-id="prod-{{ $product->id }}" data-name="{{ $product->name }}"
                      data-price="{{ $product->price }}" data-img="{{ $product->image_url }}"
                      @disabled($product->stock <= 0)
                      class="bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-50 rounded-full px-3.5 py-2 font-label text-label-sm transition-colors">
                      + Keranjang
                    </button>
                  </div>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>
  </main>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var buttons = document.querySelectorAll('[data-cat-filter]');
    var items = document.querySelectorAll('[data-cat-item]');
    if (!buttons.length || !items.length) return;

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-cat-filter');

        buttons.forEach(function (b) {
          b.classList.remove('bg-primary', 'text-on-primary');
          b.classList.add('bg-surface-container-lowest', 'border', 'border-outline-variant', 'text-on-surface');
        });
        btn.classList.add('bg-primary', 'text-on-primary');
        btn.classList.remove('bg-surface-container-lowest', 'border', 'border-outline-variant', 'text-on-surface');

        items.forEach(function (card) {
          var show = target === 'all' || card.getAttribute('data-cat-item') === target;
          card.classList.toggle('hidden', !show);
        });
      });
    });
  });
</script>
@endpush
