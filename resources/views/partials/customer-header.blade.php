  <!-- Announcement bar -->
  <div class="announce" role="region" aria-label="Store announcements">
    <div class="container announce__inner">
      <p class="announce__msg"><span aria-hidden="true">✦</span> Free shipping on orders over <strong>$49</strong> —
        Summer Sale ends soon</p>
      <div class="announce__links">
        <a href="#">Track order</a>
        <a href="#">Help</a>
        <span class="announce__cc" aria-label="Currency">USD $</span>
      </div>
    </div>
  </div>

  <!-- Header / Navbar -->
  <header class="site-header" id="site-header">
    <div class="container">
      <nav class="navbar navbar-expand-lg emp-nav" aria-label="Main navigation">
        <a class="navbar-brand emp-brand" href="{{ route('home') }}" aria-label="Orca Daily home">
          <span class="emp-brand__mark" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2"
                stroke-linejoin="round" />
              <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </span>
          <span class="emp-brand__name">Orca Daily</span>
        </a>

        <!-- Search (desktop) -->
        <form class="emp-search" role="search" aria-label="Search products">
          <label for="q" class="visually-hidden">Search products</label>
          <input id="q" type="search" class="emp-search__input" placeholder="Search for products, brands and more…"
            autocomplete="off">
          <button type="submit" class="emp-search__btn" aria-label="Search">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
              <path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </form>

        <div class="emp-nav__actions">
          <div class="promo-nav d-none d-lg-block" id="promoNavWrap">
            <button type="button" class="promo-nav__btn {{ request()->routeIs('promo.index') ? 'is-current' : '' }}" id="promoNavBtn" aria-expanded="false" aria-haspopup="true">
              <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
              <span>Promo &amp; Deals</span>
              <svg class="promo-nav__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
            <div class="promo-nav__menu" role="menu">
              <a href="{{ route('promo.index') }}#flash-sale" role="menuitem"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>Flash Sale</a>
              <a href="{{ route('promo.index') }}#deal-of-the-day" role="menuitem"><i class="bi bi-fire" aria-hidden="true"></i>Deal of the Day</a>
              <a href="{{ route('promo.index') }}#promo-spesial" role="menuitem"><i class="bi bi-tag-fill" aria-hidden="true"></i>Promo Spesial</a>
              <a href="{{ route('promo.index') }}#kode-voucher" role="menuitem"><i class="bi bi-ticket-perforated-fill" aria-hidden="true"></i>Kode Voucher</a>
            </div>
          </div>

          <a href="#" class="emp-iconlink" aria-label="Wishlist">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path
                d="M12 20s-7-4.35-9.2-8.3C1.1 8.4 2.6 5 6 5c2 0 3.2 1.2 4 2.3C10.8 6.2 12 5 14 5c3.4 0 4.9 3.4 3.2 6.7C19 15.65 12 20 12 20Z"
                stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            </svg>
            <span class="visually-hidden">Wishlist</span>
          </a>

          <!-- Dropdown Akun User (Bisa Diklik) -->
          <div class="orca-account-wrap" id="orcaAccountWrap">
            <button type="button" class="orca-account-btn" id="orcaAccountBtn" aria-expanded="false" aria-label="Account">
              <svg width="21" height="21" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                <path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" />
              </svg>
              @auth
                <span class="orca-account-name">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
              @endauth
              <svg class="orca-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>

            <div class="orca-account-menu" id="orcaAccountMenu" role="menu">
              @auth
                <div class="orca-menu-header">
                  <div class="orca-avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                  <div class="orca-user-meta">
                    <div class="orca-user-fullname">{{ auth()->user()->name }}</div>
                    <div class="orca-user-email">{{ auth()->user()->email }}</div>
                    <span class="orca-role-badge {{ auth()->user()->isAdmin() ? 'is-admin' : '' }}">
                      {{ ucfirst(auth()->user()->role) }}
                    </span>
                  </div>
                </div>

                <div class="orca-menu-divider"></div>

                <a href="{{ route('user.profile') }}" class="orca-menu-item">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/></svg>
                  <span>Detail &amp; Edit Profil</span>
                </a>

                @if(auth()->user()->isAdmin())
                  <a href="{{ route('admin.dashboard') }}" class="orca-menu-item orca-item-admin">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.8"/></svg>
                    <span>Dashboard Admin</span>
                  </a>
                @endif

                <div class="orca-menu-divider"></div>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                  @csrf
                  <button type="submit" class="orca-menu-item orca-item-logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Logout</span>
                  </button>
                </form>
              @else
                <a href="{{ route('login') }}" class="orca-menu-item" style="font-weight: 600; color: #0b5d46;">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  <span>P LOGIN</span>
                </a>
                <a href="{{ route('register') }}" class="orca-menu-item">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="8.5" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/><line x1="20" y1="8" x2="20" y2="14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><line x1="23" y1="11" x2="17" y2="11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                  <span>DAFTAR DULU LAH</span>
                </a>
              @endauth
            </div>
          </div>

          <button type="button" class="emp-cartpill" data-cart-open aria-label="Open cart">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16l-1.4 8.1a2 2 0 0 1-2 1.7H7.4a2 2 0 0 1-2-1.7L4 6Z" stroke="currentColor"
                stroke-width="1.8" stroke-linejoin="round" />
              <circle cx="9" cy="20" r="1.4" fill="currentColor" />
              <circle cx="17" cy="20" r="1.4" fill="currentColor" />
            </svg>
            <span class="emp-cartpill__label">Cart</span>
            <span class="emp-cartpill__count" data-cart-count>0</span>
          </button>
          <button class="emp-burger" type="button" aria-expanded="false" aria-controls="mobileMenu"
            aria-label="Open menu" data-menu-toggle>
            <span></span><span></span><span></span>
          </button>
        </div>
      </nav>
    </div>

    <!-- Categories row (desktop) -->
    <div class="emp-catbar">
      <div class="container">
        <ul class="emp-catbar__list" aria-label="Shop categories">
          <li><a href="{{ route('home') }}#categories" class="is-current"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg> All Categories</a></li>
          <li><a href="{{ route('home') }}#products" data-filter-link="electronics">Electronics</a></li>
          <li><a href="{{ route('home') }}#products" data-filter-link="home">Home &amp; Living</a></li>
          <li><a href="{{ route('home') }}#products" data-filter-link="fashion">Fashion</a></li>
          <li><a href="{{ route('home') }}#products" data-filter-link="sports">Sports</a></li>
          <li><a href="{{ route('home') }}#products" data-filter-link="beauty">Beauty</a></li>
          <li><a href="{{ route('home') }}#deals" class="emp-catbar__deal">Deals</a></li>
        </ul>
      </div>
    </div>
  </header>

  <!-- Mobile menu -->
  <div class="emp-mobile" id="mobileMenu" hidden>
    <form class="emp-search emp-search--mobile" role="search" aria-label="Search products">
      <label for="qm" class="visually-hidden">Search products</label>
      <input id="qm" type="search" class="emp-search__input" placeholder="Search products…" autocomplete="off">
      <button type="submit" class="emp-search__btn" aria-label="Search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
          <path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>
    </form>
    <nav aria-label="Mobile categories">
      <ul class="emp-mobile__list">
        <li><a href="{{ route('home') }}#categories">All Categories</a></li>
        <li><a href="{{ route('home') }}#products" data-filter-link="electronics">Electronics</a></li>
        <li><a href="{{ route('home') }}#products" data-filter-link="home">Home &amp; Living</a></li>
        <li><a href="{{ route('home') }}#products" data-filter-link="fashion">Fashion</a></li>
        <li><a href="{{ route('home') }}#products" data-filter-link="sports">Sports</a></li>
        <li><a href="{{ route('home') }}#products" data-filter-link="beauty">Beauty</a></li>
        <li><a href="{{ route('home') }}#deals">Deals</a></li>
        <li><a href="{{ route('promo.index') }}">Promo &amp; Deals</a></li>
        <li>
          <ul class="emp-mobile__sub">
            <li><a href="{{ route('promo.index') }}#flash-sale">Flash Sale</a></li>
            <li><a href="{{ route('promo.index') }}#deal-of-the-day">Deal of the Day</a></li>
            <li><a href="{{ route('promo.index') }}#promo-spesial">Promo Spesial</a></li>
            <li><a href="{{ route('promo.index') }}#kode-voucher">Kode Voucher</a></li>
          </ul>
        </li>
      </ul>
    </nav>
    <div class="emp-mobile__foot">
      @auth
        <a href="{{ route('user.profile') }}" class="btn-line">Profil ({{ auth()->user()->name }})</a>
      @else
        <a href="{{ route('login') }}" class="btn-line">Login</a>
      @endauth
      <a href="#" class="btn-line">Wishlist</a>
    </div>
  </div>
