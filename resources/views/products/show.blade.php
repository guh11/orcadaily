@extends('layouts.app')

@section('title', $product->name)
@section('description', $product->description ?? 'Detail produk di katalog Orca Daily.')

@section('content')
  @php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $imgUrl = $product->image_url;
    $catName = $product->category_name ?? 'Umum';
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
  @endphp

  <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-on-surface-variant">
      <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('products.index') }}" class="hover:text-primary">Katalog</a>
      <span aria-hidden="true">/</span>
      <span class="text-on-surface truncate max-w-[60vw]">{{ $product->name }}</span>
    </nav>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-5">
        <div class="orca-product-media rounded-xl bg-surface-container-lowest border border-outline-variant shadow-sm">
          <img src="{{ $imgUrl }}" alt="{{ $product->name }}"
            class="orca-product-img {{ $product->image_focus_class }}">
          @if ($product->stock > 5)
            <span class="absolute top-4 left-4 bg-primary text-on-primary px-3 py-1 rounded-full font-label text-label-sm shadow-sm">Stok Aman</span>
          @elseif ($product->stock > 0)
            <span class="absolute top-4 left-4 bg-promo-accent text-on-promo-accent px-3 py-1 rounded-full font-label text-label-sm shadow-sm">Stok Menipis</span>
          @else
            <span class="absolute top-4 left-4 bg-error text-on-error px-3 py-1 rounded-full font-label text-label-sm shadow-sm">Stok Habis</span>
          @endif
        </div>
      </div>

      <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg sm:p-gutter-xl shadow-sm flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center gap-2">
          <span class="bg-primary-container text-on-primary-container px-3 py-1 rounded-full font-label text-label-sm">{{ ucfirst($catName) }}</span>
          <span class="font-label text-label-sm text-on-surface-variant">Berat {{ $product->weight_gram ?? 0 }}gr</span>
        </div>

        <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-on-surface break-words">{{ $product->name }}</h1>

        <div class="flex flex-wrap items-baseline gap-3">
          <span class="font-display text-headline-lg text-primary tabular-nums">{{ $rupiah($product->price) }}</span>
          @if ($product->stock > 0)
            <span class="font-label text-label-md text-primary">Tersedia ({{ $product->stock }} pcs)</span>
          @else
            <span class="font-label text-label-md text-error">Stok habis</span>
          @endif
        </div>

        <p class="font-body text-body-lg text-on-surface-variant leading-relaxed">
          {{ $product->description ?? 'Olahan lauk beku praktis berkualitas dari dapur Orca Daily Batam.' }}
        </p>

        <div class="pt-gutter-sm border-t border-outline-variant flex flex-wrap items-center gap-3">
          @if ($isAdmin)
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-lg py-3 font-label text-label-lg transition-colors">
              Kelola di Admin
            </a>
          @else
            <div data-stepper class="inline-flex items-center border border-outline-variant rounded-full bg-surface-container-low/50 px-2 py-1">
              <button type="button" data-step="-1" aria-label="Kurangi jumlah" class="w-9 h-9 rounded-full hover:bg-frost-mint font-title text-title-lg text-on-surface">&minus;</button>
              <input type="text" inputmode="numeric" value="1" data-qty aria-label="Jumlah"
                class="w-12 text-center border-0 bg-transparent font-label text-label-lg text-on-surface focus:ring-0 tabular-nums">
              <button type="button" data-step="1" aria-label="Tambah jumlah" class="w-9 h-9 rounded-full hover:bg-frost-mint font-title text-title-lg text-on-surface">+</button>
            </div>

            <button type="button"
              data-add-to-cart data-qty-source
              data-id="prod-{{ $product->id }}" data-name="{{ $product->name }}"
              data-price="{{ $product->price }}" data-img="{{ $imgUrl }}"
              @disabled($product->stock <= 0)
              class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-50 rounded-full px-gutter-xl py-3 font-label text-label-lg transition-colors">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_cart</span>
              <span>{{ $product->stock <= 0 ? 'Stok Habis' : '+ Keranjang' }}</span>
            </button>
          @endif

          <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center border border-outline-variant hover:border-primary rounded-full px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors">
            Kembali
          </a>
        </div>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden" aria-label="Informasi lengkap produk">
      <div class="flex items-center gap-2 px-gutter-lg pt-gutter-lg border-b border-outline-variant" role="tablist" aria-label="Tab informasi produk">
        <button type="button" role="tab" id="tab-desc" aria-controls="panel-desc" aria-selected="true"
          data-product-tab="panel-desc"
          class="px-5 py-2.5 rounded-t-lg font-label text-label-lg bg-primary text-on-primary transition-colors">
          Deskripsi
        </button>
        <button type="button" role="tab" id="tab-specs" aria-controls="panel-specs" aria-selected="false"
          data-product-tab="panel-specs"
          class="px-5 py-2.5 rounded-t-lg font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">
          Spesifikasi
        </button>
      </div>

      <div class="p-gutter-lg sm:p-gutter-xl">
        <div id="panel-desc" role="tabpanel" aria-labelledby="tab-desc" data-product-panel>
          <p class="font-body text-body-lg text-on-surface-variant leading-relaxed">
            {{ $product->description ?? 'Belum ada deskripsi tambahan untuk produk ini.' }}
          </p>
        </div>

        <div id="panel-specs" role="tabpanel" aria-labelledby="tab-specs" data-product-panel hidden>
          <div class="overflow-x-auto border border-outline-variant rounded-xl max-w-2xl">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface-container-low text-on-surface">
                <tr>
                  <th scope="col" class="px-4 py-3 font-label text-label-md border-b border-outline-variant w-44">Atribut</th>
                  <th scope="col" class="px-4 py-3 font-label text-label-md border-b border-outline-variant">Keterangan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant font-body text-body-md">
                <tr class="bg-surface-container-lowest">
                  <th scope="row" class="px-4 py-3 font-label text-on-surface-variant">Nama Produk</th>
                  <td class="px-4 py-3 font-semibold text-on-surface">{{ $product->name }}</td>
                </tr>
                <tr class="bg-surface-container-low/30">
                  <th scope="row" class="px-4 py-3 font-label text-on-surface-variant">Kategori</th>
                  <td class="px-4 py-3 font-semibold text-on-surface">{{ ucfirst($catName) }}</td>
                </tr>
                <tr class="bg-surface-container-lowest">
                  <th scope="row" class="px-4 py-3 font-label text-on-surface-variant">Harga Satuan</th>
                  <td class="px-4 py-3 font-semibold text-primary tabular-nums">{{ $rupiah($product->price) }}</td>
                </tr>
                <tr class="bg-surface-container-low/30">
                  <th scope="row" class="px-4 py-3 font-label text-on-surface-variant">Stok Tersedia</th>
                  <td class="px-4 py-3 font-semibold text-on-surface tabular-nums">{{ $product->stock }} unit</td>
                </tr>
                <tr class="bg-surface-container-lowest">
                  <th scope="row" class="px-4 py-3 font-label text-on-surface-variant">Berat Bersih</th>
                  <td class="px-4 py-3 font-semibold text-on-surface tabular-nums">{{ $product->weight_gram ?? 0 }} g</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    @include('partials.product-reviews', ['product' => $product])

    @if (! empty($relatedProducts) && $relatedProducts->isNotEmpty())
      <section class="pt-gutter-xl border-t border-outline-variant flex flex-col gap-gutter-lg" aria-labelledby="rel-h">
        <div>
          <span class="font-label text-label-md text-primary uppercase tracking-wider">Produk Lainnya</span>
          <h2 id="rel-h" class="font-headline text-headline-lg text-on-surface mt-1">Mungkin Kamu Juga Perlu</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
          @foreach ($relatedProducts as $rel)
            <article class="group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-surface-enter flex flex-col">
              <a href="{{ route('products.show', $rel->id) }}" class="orca-product-media">
                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy"
                  class="orca-product-img {{ $rel->image_focus_class }}">
              </a>
              <div class="p-gutter-md flex flex-col gap-1.5 flex-1">
                <h3 class="font-title text-title-md text-on-surface line-clamp-1">
                  <a href="{{ route('products.show', $rel->id) }}" class="hover:text-primary">{{ $rel->name }}</a>
                </h3>
                <div class="mt-auto pt-gutter-sm flex items-center justify-between gap-2">
                  <span class="font-headline text-title-lg text-primary tabular-nums">{{ $rupiah($rel->price) }}</span>
                  @unless ($isAdmin)
                    <button type="button"
                      data-add-to-cart data-id="prod-{{ $rel->id }}" data-name="{{ $rel->name }}"
                      data-price="{{ (float) $rel->price }}" data-img="{{ $rel->image_url }}"
                      @disabled($rel->stock <= 0)
                      class="bg-primary text-on-primary hover:bg-primary-dark disabled:opacity-50 rounded-full px-gutter-md py-2 font-label text-label-md transition-colors">
                      + Keranjang
                    </button>
                  @endunless
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    @endif
  </main>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('[data-product-tab]');
    var panels = document.querySelectorAll('[data-product-panel]');
    if (!tabs.length || !panels.length) return;

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var targetId = tab.getAttribute('data-product-tab');

        tabs.forEach(function (t) {
          var active = t === tab;
          t.setAttribute('aria-selected', active ? 'true' : 'false');
          t.classList.toggle('bg-primary', active);
          t.classList.toggle('text-on-primary', active);
          t.classList.toggle('text-on-surface-variant', !active);
        });

        panels.forEach(function (panel) {
          panel.hidden = panel.id !== targetId;
        });
      });
    });
  });
</script>
@endpush
