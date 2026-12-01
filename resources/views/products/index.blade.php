<!DOCTYPE html>
<html lang="id">
  <head>
    <script>document.documentElement.classList.add('js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orca Daily &mdash; Dashboard Katalog Manajemen</title>
    <meta name="description" content="Dashboard Katalog Manajemen Produk dan Inventaris Orca Daily.">
    <meta name="theme-color" content="#0c6b58">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Path CSS Emporium sesuai folder public/asset --}}
    <link rel="stylesheet" href="{{ asset('asset/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
  </head>
  <body>
    <a class="skip-link" href="#main">Langsung ke konten</a>
    @php
        $categories = $products->pluck('category_name')->filter()->unique();
        $totalProducts = $products->count();
        $totalCategories = $categories->count();
        $totalStock = $products->sum('stock');
        $lowStockProducts = $products->where('stock', '<=', 5);
    @endphp
    <!-- Header / Navbar -->
    <header class="site-header" id="site-header">
      <div class="container">
        <nav class="navbar navbar-expand-lg emp-nav" aria-label="Navigasi Utama">
          <a class="navbar-brand emp-brand" href="#" aria-label="Orca Daily Dashboard">
            <span class="emp-brand__mark" aria-hidden="true">
              <img src="{{ asset('asset/img/lOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily" style="width: 40px; height: 40px; object-fit: contain; border-radius: 10px;">
            </span>
            <span class="emp-brand__name">Orca Daily</span>
          </a>
          <!-- Search (desktop) -->
          <form action="{{ url()->current() }}" method="GET" class="emp-search" role="search" aria-label="Cari produk di katalog">
              <label for="q" class="visually-hidden">Cari produk</label>
              <input id="q" name="q" type="search" value="{{ request('q') }}" class="emp-search__input" placeholder="Cari nama produk, kategori, atau kode..." autocomplete="off">
              <button type="submit" class="emp-search__btn" aria-label="Cari">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle>
                      <path d="M20 20L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                  </svg>
              </button>
          </form>
          <div class="emp-nav__actions">
            <a href="#low-stock" class="emp-iconlink" aria-label="Peringatan Stok" title="Stok Menipis">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="visually-hidden">Peringatan Stok</span>
            </a>
            <a href="#" class="emp-iconlink" aria-label="Profil Admin" title="Admin Orca Daily">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
              <span class="visually-hidden">Admin</span>
            </a>
            <button type="button" class="emp-cartpill" data-cart-open aria-label="Ringkasan Item Terpilih">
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
      <!-- Categories row (Dinamis dari Database) -->
      <div class="emp-catbar">
        <div class="container">
          <ul class="emp-catbar__list" aria-label="Kategori Katalog">
            <li><a href="#products" data-filter-link="all" class="is-current"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> Semua Kategori</a></li>
            @foreach ($categories as $cat)
              <li><a href="#products" data-filter-link="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</a></li>
            @endforeach
            <li><a href="#low-stock" class="emp-catbar__deal">Pantauan Stok</a></li>
          </ul>
        </div>
      </div>
    </header>
    <!-- Mobile menu -->
    <div class="emp-mobile" id="mobileMenu" hidden>
      <form class="emp-search emp-search--mobile" role="search" aria-label="Cari produk">
        <label for="qm" class="visually-hidden">Cari produk</label>
        <input id="qm" type="search" class="emp-search__input" placeholder="Cari produk…" autocomplete="off">
        <button type="submit" class="emp-search__btn" aria-label="Cari">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </form>
      <nav aria-label="Kategori Mobile">
        <ul class="emp-mobile__list">
          <li><a href="#categories">Semua Kategori</a></li>
          @foreach ($categories as $cat)
            <li><a href="#products" data-filter-link="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</a></li>
          @endforeach
          <li><a href="#low-stock">Pantauan Stok</a></li>
        </ul>
      </nav>
      <div class="emp-mobile__foot">
        <a href="#products" class="btn-line">Daftar Produk</a>
        <a href="#categories" class="btn-line">Kategori</a>
      </div>
    </div>
    <main id="main">
      <!-- Hero Dashboard Ringkasan -->
      <section class="hero" aria-label="Ringkasan Dashboard">
        <div class="container">
          <div class="hero__grid">
            <div class="hero__main">
              <p class="hero__eyebrow reveal">Katalog Produk • Orca Daily</p>
              <h1 class="hero__title reveal">Lauk & frozen food praktis, <em>siap masak kapan saja.</em></h1>
              <p class="hero__lead reveal">Temukan berbagai pilihan menu ungkepan berbumbu meresap, camilan beku, &amp; dan kebutuhan dapur harian dengan stok terbaru langsung dari toko.</p>
              <div class="hero__cta reveal">
                <a href="#products" class="btn-emp btn-emp--primary">Lihat Daftar Produk</a>
              </div>
            </div>
            <div class="hero__media">
              <img src="{{ asset('asset/img/POSTER.jpg') }}" class="img-fluid" style="width: 640px; height: 680px; object-fit: contain;" alt="Menu Ungkepan">
              <div class="hero__badge" aria-hidden="true">
                <span class="hero__badge-off">{{ $totalProducts }}</span>
                <span class="hero__badge-txt">Item<br>Terdata</span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Ringkasan Kategori Produk (Dinamis dari Database) -->
      <section class="section" id="categories" aria-labelledby="cat-h">
        <div class="container">
          <div class="section__head">
            <div>
              <p class="eyebrow">PILIH KATEGORI</p>
              <h2 class="section__title" id="cat-h">Kategori Pilihan</h2>
            </div>
            <a href="#products" class="section__link">Tampilkan semua produk →</a>
          </div>
          <div class="cats">
            @forelse ($categories as $cat)
              @php
                $sampleProduct = $products->firstWhere('category_name', $cat);
                $countByCat = $products->where('category_name', $cat)->count();
              @endphp
              <a href="#products" class="cat reveal" data-filter-link="{{ \Illuminate\Support\Str::slug($cat) }}">
                <span class="cat__img">
                  <img src="{{ $sampleProduct ? $sampleProduct->image_url : asset('asset/img/makanan.jpg') }}" width="200" height="200" loading="lazy" alt="{{ $cat }}">
                </span>
                <span class="cat__name">{{ $cat }}</span>
                <span class="cat__count">{{ $countByCat }} item tersedia</span>
              </a>
            @empty
              <p class="text-muted">Belum ada kategori di database.</p>
            @endforelse
          </div>
        </div>
      </section>
      <!-- Sorotan Produk Otomatis (Auto-Slider dengan Progress Bar) -->
      @if($products->isNotEmpty())
        @php
          $sliderItems = $products->map(function($item) {
            return [
              'name' => $item->name,
              'category' => $item->category_name ?? 'Umum',
              'weight' => $item->weight_gram ?? 0,
              'description' => $item->description ?? 'Produk terdaftar dalam sistem katalog manajemen Orca Daily.',
              'price' => 'Rp ' . number_format($item->price, 0, ',', '.'),
              'stock' => $item->stock,
              'image' => $item->image_url,
            ];
          })->values();
          $firstItem = $sliderItems[0];
        @endphp
        <section class="section deal" id="low-stock" aria-labelledby="deal-h">
          <div class="container">
            <div class="deal__card reveal" id="highlight-card">
              <div class="deal__media">
                <img id="hl-img" src="{{ $firstItem['image'] }}" width="520" height="440" style="object-fit: cover; object-position: center;" loading="lazy" alt="{{ $firstItem['name'] }}">
                <span class="deal__flag" id="hl-counter">MENU PILIHAN (1 / {{ count($sliderItems) }})</span>
              </div>
              <div class="deal__body">
                <p class="eyebrow eyebrow--light" id="hl-meta">Kategori: {{ $firstItem['category'] }} · Berat: {{ $firstItem['weight'] }}g</p>
                <h2 class="deal__title" id="deal-h">{{ $firstItem['name'] }}</h2>
                <p class="deal__desc" id="hl-desc">{{ $firstItem['description'] }}</p>

                <div class="deal__price">
                  <span class="price-now" id="hl-price">{{ $firstItem['price'] }}</span>
                  <span class="price-save" id="hl-stock-badge">Stok: {{ $firstItem['stock'] }} unit</span>
                </div>
                <div class="deal__stock">
                  <p id="hl-status">
                    Status: <strong>{{ $firstItem['stock'] > 0 ? 'Tersedia' : 'Stok Habis' }}</strong>
                  </p>
                </div>
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                  <a href="#products" class="btn-emp btn-emp--primary btn-emp--lg">Lihat Daftar Produk</a>
                </div>
              </div>
            </div>
          </div>
        </section>
      @endif
      <!-- Daftar Manajemen Produk (Dinamis dari Database) -->
      <section class="section" id="products" aria-labelledby="prod-h">
        <div class="container">
          <div class="section__head">
            <div>
              <p class="eyebrow">KATALOG MENU</p>
              <h2 class="section__title" id="prod-h">Semua Menu ({{ $totalProducts }})</h2>
            </div>
          </div>
          <!-- Tombol Filter Kategori -->
          <div class="filters" role="tablist" aria-label="Filter produk berdasarkan kategori">
            <button class="filter is-active" data-filter="all" role="tab" aria-selected="true">Semua Produk</button>
            @foreach ($categories as $cat)
              <button class="filter"
                      data-filter="{{ \Illuminate\Support\Str::slug($cat) }}"
                      role="tab"
                      aria-selected="false">
                {{ $cat }}
              </button>
            @endforeach
          </div>
          <!-- Grid Produk -->
          <div class="pgrid" data-products>
            @forelse ($products as $item)
              <article class="pcard reveal" data-category="{{ \Illuminate\Support\Str::slug($item->category_name ?? 'umum') }}">
                <div class="pcard__media">
                  @if($item->stock > 5)
                    <span class="badge-emp badge-emp--best">Stok Aman</span>
                  @elseif($item->stock > 0)
                    <span class="badge-emp badge-emp--sale">Stok Menipis</span>
                  @else
                    <span class="badge-emp badge-emp--deal">Habis</span>
                  @endif
                  <a href="{{ route('products.show', $item->id) }}" class="pcard__imglink">
                    <img src="{{ $item->image_url }}" width="300" height="300" style="object-fit: cover; object-position: center;" loading="lazy" alt="{{ $item->name }}">
                  </a>
                  <button class="pcard__quick" type="button"
                    data-add-to-cart
                    data-id="prod-{{ $item->id }}"
                    data-name="{{ $item->name }}"
                    data-price="{{ $item->price }}"
                    data-img="{{ $item->image_url }}">
                    Pilih ke Draft
                  </button>
                </div>
                <div class="pcard__body">
                  <span class="pcard__cat">{{ $item->category_name ?? 'Umum' }}</span>
                  <h3 class="pcard__title"><a href="{{ route('products.show', $item->id) }}">{{ $item->name }}</a></h3>
                  <p class="text-muted small mb-1">{{ $item->description }}</p>
                  <div class="pcard__rate">
                    <span class="pcard__rnum">Stok: <strong>{{ $item->stock }}</strong> | Berat: {{ $item->weight_gram }}g</span>
                  </div>
                  <div class="pcard__price">
                    <span class="price-now">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                  </div>
                </div>
              </article>
            @empty
              <p class="pgrid__empty">Belum ada produk di database. Silakan jalankan seeder atau tambahkan data.</p>
            @endforelse
          </div>
          <p class="pgrid__empty" data-empty hidden>Tidak ada produk dalam kategori ini.</p>
        </div>
      </section>
    <!-- Footer -->
    <footer class="foot">
      <div class="container">
        <div class="foot__top">
          <div class="foot__brandcol">
            <a class="emp-brand emp-brand--foot" href="#" aria-label="Orca Daily Home">
              <span class="emp-brand__mark" aria-hidden="true">
                <img src="{{ asset('asset/img/lOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily" style="width: 40px; height: 40px; object-fit: contain; border-radius: 10px;">
              </span>
              <span class="emp-brand__name">Orca Daily</span>
            </a>
            <p class="foot__blurb">Katalog frozen food dan lauk praktis untuk kebutuhan harian &amp; — pilih menu favoritmu dan cek ketersediaan stok dengan mudah.</p>
          </div>
          <div class="foot__links">
          </div>
        </div>
        <div class="foot__bottom">
          <p>&copy; 2026 Orca Daily &mdash; Semua hak dilindungi.</p>
        </div>
      </div>
    </footer>
    <!-- Drawer Draft / Seleksi Produk -->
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
        <p>Belum ada produk yang dipilih ke daftar draft.</p>
        <button type="button" class="btn-emp btn-emp--ghost" data-cart-close>Kembali ke Katalog</button>
      </div>
      <div class="cart__foot" data-cart-foot hidden>
        <div class="cart__subtotal">
          <span>Estimasi Nilai</span>
          <strong data-cart-subtotal>Rp 0</strong>
        </div>
        <button type="button" class="btn-emp btn-emp--primary btn-emp--block" data-cart-close>Selesai Tinjau</button>
      </div>
    </aside>
    <!-- Toasts -->
    <div class="toasts" data-toasts aria-live="polite" aria-atomic="false"></div>
    {{-- Path JS Emporium sesuai folder public/asset --}}
    <script src="{{ asset('asset/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/js/main.js') }}"></script>
    @if($products->isNotEmpty())
      <script>
        const items = @json($sliderItems ?? []);
        let currentIndex = 0;
        document.addEventListener('DOMContentLoaded', function () {
            const duration = 5000;
            if (!Array.isArray(items) || items.length === 0) return;
            const imgEl = document.getElementById('hl-img');
            const counterEl = document.getElementById('hl-counter');
            const metaEl = document.getElementById('hl-meta');
            const titleEl = document.getElementById('deal-h');
            const descEl = document.getElementById('hl-desc');
            const priceEl = document.getElementById('hl-price');
            const stockBadgeEl = document.getElementById('hl-stock-badge');
            const statusEl = document.getElementById('hl-status');
            const nextBtn = document.getElementById('hl-next-btn');
            function renderSlide(index) {
                const item = items[index];
                if (!item) return;
                if (imgEl) {
                    imgEl.src = item.image;
                    imgEl.alt = item.name;
                }
                if (counterEl) counterEl.textContent = `MENU PILIHAN (${index + 1} / ${items.length})`;
                if (metaEl) metaEl.textContent = `Kategori: ${item.category} · Berat: ${item.weight}g`;
                if (titleEl) titleEl.textContent = item.name;
                if (descEl) descEl.textContent = item.description;
                if (priceEl) priceEl.textContent = item.price;
                if (stockBadgeEl) stockBadgeEl.textContent = `Stok: ${item.stock} unit`;
                if (statusEl) {
                    const statusText = Number(item.stock) > 0 ? 'Tersedia' : 'Stok Habis';
                    statusEl.innerHTML = `Status: <strong>${statusText}</strong>`;
                }
            }
            function nextSlide() {
                currentIndex = (currentIndex + 1) % items.length;
                renderSlide(currentIndex);
            }
            renderSlide(currentIndex);
            setInterval(nextSlide, duration);
            if (nextBtn) {
                nextBtn.addEventListener('click', nextSlide);
            }
        });
      </script>
    @endif
  </body>
</html>