<!DOCTYPE html>
<html lang="id">
  <head>
    <script>document.documentElement.classList.add('js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} &mdash; Orca Daily</title>
    <meta name="description" content="{{ $product->description ?? 'Detail produk di katalog Orca Daily.' }}">
    <meta name="theme-color" content="#0c6b58">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    {{-- Path CSS Emporium sesuai folder public/asset --}}
    <link rel="stylesheet" href="{{ asset('asset/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/orca-store.css') }}">
  </head>
  <body>
    <a class="skip-link" href="#main">Langsung ke konten</a>
    @php
      $imgUrl = $product->image_url;
      $catName = $product->category_name ?? 'Umum';
      $catSlug = \Illuminate\Support\Str::slug($catName);
    @endphp
    <!-- Header / Navbar -->
    <header class="site-header" id="site-header">
      <div class="container">
        <nav class="navbar navbar-expand-lg emp-nav" aria-label="Navigasi Utama">
          <a class="navbar-brand emp-brand" href="{{ url('/') }}" aria-label="Beranda Orca Daily">
            <span class="emp-brand__mark" aria-hidden="true">
              <img src="{{ asset('asset/img/lOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily" style="width: 40px; height: 40px; object-fit: contain; border-radius: 10px;">
            </span>
            <span class="emp-brand__name">Orca Daily</span>
          </a>
          <div class="emp-nav__actions">
            <button type="button" class="emp-cartpill" data-cart-open aria-label="Buka draft">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16l-1.4 8.1a2 2 0 0 1-2 1.7H7.4a2 2 0 0 1-2-1.7L4 6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.4" fill="currentColor"/><circle cx="17" cy="20" r="1.4" fill="currentColor"/></svg>
              <span class="emp-cartpill__label">Draft</span>
              <span class="emp-cartpill__count" data-cart-count>0</span>
            </button>
            <button class="emp-burger" type="button" aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu" data-menu-toggle>
              <span></span><span></span><span></span>
            </button>
          </div>
        </nav>
      </div>
    </header>
    <!-- Mobile menu -->
    <div class="emp-mobile" id="mobileMenu" hidden>
      <nav aria-label="Menu Mobile">
        <ul class="emp-mobile__list">
          <li><a href="{{ url('/') }}">Beranda Katalog</a></li>
          <li><a href="{{ url('/') }}#categories">Kategori</a></li>
          <li><a href="{{ url('/') }}#products">Daftar Produk</a></li>
        </ul>
      </nav>
    </div>
    <main id="main">
      <div class="container">
        <!-- Breadcrumb -->
        <nav class="crumb" aria-label="Breadcrumb">
          <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="{{ url('/') }}#products">{{ $catName }}</a></li>
            <li aria-current="page">{{ $product->name }}</li>
          </ol>
        </nav>
        <!-- Product Detail -->
        <section class="pdp" aria-labelledby="pdp-title">
          <!-- Gallery -->
          <div class="pdp__gallery">
            <div class="gallery">
              <div class="gallery__main">
                @if($product->stock > 5)
                  <span class="badge-emp badge-emp--best">Stok Aman</span>
                @elseif($product->stock > 0)
                  <span class="badge-emp badge-emp--sale">Stok Menipis</span>
                @else
                  <span class="badge-emp badge-emp--deal">Habis</span>
                @endif
                <button class="gallery__zoom" type="button" data-lightbox-open aria-label="Perbesar gambar">
                  <img src="{{ $imgUrl }}" width="640" height="640" style="object-fit: cover; object-position: center;" alt="{{ $product->name }}" data-main-image fetchpriority="high">
                </button>
              </div>
              <ul class="gallery__thumbs" role="tablist" aria-label="Thumbnail gambar produk">
                <li>
                  <button class="gallery__thumb is-active" type="button" role="tab" aria-selected="true"
                    data-thumb data-full="{{ $imgUrl }}">
                    <img src="{{ $imgUrl }}" width="80" height="80" style="object-fit: cover; object-position: center;" loading="lazy" alt="Tampilan utama {{ $product->name }}">
                  </button>
                </li>
              </ul>
            </div>
          </div>
          <!-- Info -->
          <div class="pdp__info">
            <p class="pdp__brand">{{ $catName }}</p>
            <h1 class="pdp__title" id="pdp-title">{{ $product->name }}</h1>
            <div class="pdp__meta">
              <span class="pdp__sku">SKU: #{{ $product->id }}</span>
              <span class="pdp__sku">Berat: {{ $product->weight_gram ?? 0 }}g</span>
              @if($product->stock > 0)
                <span class="pdp__instock">Stok tersedia ({{ $product->stock }} unit)</span>
              @else
                <span class="pdp__sku" style="color: #b91c1c;">Stok habis</span>
              @endif
            </div>
            <div class="pdp__price">
              <span class="price-now">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            <p class="pdp__lead">
              {{ $product->description ?? 'Informasi detail produk yang terdaftar di katalog manajemen Orca Daily.' }}
            </p>
            <!-- Qty + Aksi -->
            <div class="pdp__buy">
              <div class="stepper" data-stepper>
                <button type="button" class="stepper__btn" data-step="-1" aria-label="Kurangi jumlah">−</button>
                <input type="text" inputmode="numeric" class="stepper__input" value="1" data-qty aria-label="Jumlah">
                <button type="button" class="stepper__btn" data-step="1" aria-label="Tambah jumlah">+</button>
              </div>
              <button type="button" class="btn-emp btn-emp--primary btn-emp--lg"
                data-add-to-cart
                data-id="prod-{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-img="{{ $imgUrl }}"
                data-qty-source>
                Tambah ke Draft
              </button>
              <a href="{{ route('products.index') }}#products" class="btn-emp btn-emp--ghost">Kembali</a>
            </div>
          </div>
        </section>
        <!-- Tabs Detail & Spesifikasi -->
        <section class="ptabs" aria-label="Informasi lengkap produk">
          <div class="ptabs__nav" role="tablist" aria-label="Tab informasi produk">
            <button class="ptab is-active" role="tab" id="tab-desc" aria-controls="panel-desc" aria-selected="true" tabindex="0">Deskripsi</button>
            <button class="ptab" role="tab" id="tab-specs" aria-controls="panel-specs" aria-selected="false" tabindex="-1">Spesifikasi</button>
          </div>
          <div class="ptabs__panels">
            <div class="ppanel is-active" id="panel-desc" role="tabpanel" aria-labelledby="tab-desc" tabindex="0">
              <div class="prose">
                <p>{{ $product->description ?? 'Belum ada deskripsi tambahan untuk produk ini.' }}</p>
                <h3>Ringkasan Produk</h3>
                <ul>
                  <li>Nama Produk: <strong>{{ $product->name }}</strong></li>
                  <li>Kategori: <strong>{{ $catName }}</strong></li>
                  <li>Harga Satuan: <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></li>
                  <li>Sisa Stok: <strong>{{ $product->stock }} unit</strong></li>
                </ul>
              </div>
            </div>
            <div class="ppanel" id="panel-specs" role="tabpanel" aria-labelledby="tab-specs" tabindex="0" hidden>
              <table class="spec">
                <tbody>
                  <tr><th scope="row">ID Produk</th><td>{{ $product->id }}</td></tr>
                  <tr><th scope="row">Nama Produk</th><td>{{ $product->name }}</td></tr>
                  <tr><th scope="row">Kategori</th><td>{{ $catName }}</td></tr>
                  <tr><th scope="row">Harga</th><td>Rp {{ number_format($product->price, 0, ',', '.') }}</td></tr>
                  <tr><th scope="row">Stok</th><td>{{ $product->stock }} unit</td></tr>
                  <tr><th scope="row">Berat</th><td>{{ $product->weight_gram ?? 0 }} g</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
        @include('partials.product-reviews', ['product' => $product])
        <!-- Produk Lainnya (Jika $relatedProducts dikirim dari Controller) -->
        @if(!empty($relatedProducts) && $relatedProducts->isNotEmpty())
          <section class="section" aria-labelledby="rel-h">
            <div class="section__head">
              <div>
                <p class="eyebrow">Produk Lain di Katalog</p>
                <h2 class="section__title" id="rel-h">Mungkin Kamu Juga Perlu</h2>
              </div>
            </div>
            <div class="pgrid pgrid--rel">
              @foreach ($relatedProducts as $rel)
                <article class="pcard">
                  <div class="pcard__media">
                    <span class="badge-emp badge-emp--best">{{ $rel->stock > 0 ? 'Stok: ' . $rel->stock : 'Habis' }}</span>
                    <a href="{{ route('products.show', $rel->id) }}" class="pcard__imglink">
                      <img src="{{ $rel->image_url }}" width="300" height="300" style="object-fit: cover; object-position: center;" loading="lazy" alt="{{ $rel->name }}">
                    </a>
                  </div>
                  <div class="pcard__body">
                    <span class="pcard__cat">{{ $rel->category_name ?? 'Umum' }}</span>
                    <h3 class="pcard__title"><a href="{{ route('products.show', $rel->id) }}">{{ $rel->name }}</a></h3>
                    <div class="pcard__price">
                      <span class="price-now">Rp {{ number_format($rel->price, 0, ',', '.') }}</span>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>
          </section>
        @endif
      </div>
    </main>
    <!-- Footer -->
    <footer class="foot">
      <div class="container">
        <div class="foot__bottom">
          <p>&copy; 2026 Orca Daily &mdash; Semua hak dilindungi.</p>
        </div>
      </div>
    </footer>
    <!-- Cart / Draft Drawer -->
    <div class="cart-overlay" data-cart-overlay hidden></div>
    <aside class="cart" id="cartDrawer" aria-label="Draft Seleksi Produk" aria-modal="true" role="dialog" aria-hidden="true" tabindex="-1">
      <div class="cart__head">
        <h2 class="cart__title">Draft Seleksi <span data-cart-count-text>(0)</span></h2>
        <button type="button" class="cart__close" data-cart-close aria-label="Tutup panel">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </div>
      <ul class="cart__items" data-cart-items></ul>
      <div class="cart__empty" data-cart-empty>
        <p>Belum ada produk di draft.</p>
        <button type="button" class="btn-emp btn-emp--ghost" data-cart-close>Kembali</button>
      </div>
      <div class="cart__foot" data-cart-foot hidden>
        <div class="cart__subtotal">
          <span>Estimasi Nilai</span>
          <strong data-cart-subtotal>Rp 0</strong>
        </div>
        <button type="button" class="btn-emp btn-emp--primary btn-emp--block" data-cart-close>Selesai Tinjau</button>
      </div>
    </aside>
    <!-- Lightbox -->
    <div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Viewer gambar produk">
      <button class="lightbox__close" type="button" data-lightbox-close aria-label="Tutup viewer gambar">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
      <img src="{{ $imgUrl }}" width="900" height="900" style="object-fit: cover; object-position: center;" alt="Gambar {{ $product->name }}" data-lightbox-img>
    </div>
    <!-- Toasts -->
    <div class="toasts" data-toasts aria-live="polite" aria-atomic="false"></div>
    {{-- Path JS Emporium sesuai folder public/asset --}}
    <script src="{{ asset('asset/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/js/main.js') }}"></script>
  </body>
</html>