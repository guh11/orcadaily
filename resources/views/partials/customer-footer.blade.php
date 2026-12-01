  <!-- Footer -->
  <footer class="foot">
    <div class="container">
      <div class="foot__top">
        <div class="foot__brandcol">
          <a class="emp-brand emp-brand--foot" href="{{ route('home') }}" aria-label="Orca Daily home">
            <span class="emp-brand__mark" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 26 26" fill="none">
                <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor"
                  stroke-width="2" stroke-linejoin="round" />
                <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <span class="emp-brand__name">Orca Daily</span>
          </a>
          <p class="foot__blurb">The everything store for people who like a good deal — electronics, home, fashion,
            sports and beauty, shipped fast and fairly priced.</p>
          <ul class="foot__social" aria-label="Social media">
            <li><a href="#" aria-label="Emporium on X"><svg width="18" height="18" viewBox="0 0 24 24"
                  fill="currentColor" aria-hidden="true">
                  <path
                    d="M18.9 2H22l-7.3 8.4L23 22h-6.8l-5.3-6.9L4.8 22H2l7.8-9L1.5 2h6.9l4.8 6.3L18.9 2Zm-2.4 18h1.9L7.6 4H5.6l10.9 16Z" />
                </svg></a></li>
            <li><a href="#" aria-label="Emporium on Instagram"><svg width="18" height="18" viewBox="0 0 24 24"
                  fill="none" aria-hidden="true">
                  <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8" />
                  <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                  <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" />
                </svg></a></li>
            <li><a href="#" aria-label="Emporium on Facebook"><svg width="18" height="18" viewBox="0 0 24 24"
                  fill="currentColor" aria-hidden="true">
                  <path
                    d="M14 9h3V5.5h-3c-2.2 0-4 1.8-4 4V12H7v3.5h3V22h3.5v-6.5H16l.5-3.5h-3v-1.7c0-.7.5-1.3 1.3-1.3Z" />
                </svg></a></li>
            <li><a href="#" aria-label="Emporium on YouTube"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                  aria-hidden="true">
                  <rect x="3" y="6" width="18" height="12" rx="3" stroke="currentColor" stroke-width="1.8" />
                  <path d="M11 9.5v5l4-2.5-4-2.5Z" fill="currentColor" />
                </svg></a></li>
          </ul>
        </div>
        <div class="foot__links">
          <div class="foot__col">
            <h3>Shop</h3>
            <ul>
              <li><a href="{{ route('home') }}#products" data-filter-link="electronics">Electronics</a></li>
              <li><a href="{{ route('home') }}#products" data-filter-link="home">Home &amp; Living</a></li>
              <li><a href="{{ route('home') }}#products" data-filter-link="fashion">Fashion</a></li>
              <li><a href="{{ route('home') }}#products" data-filter-link="sports">Sports</a></li>
              <li><a href="{{ route('home') }}#deals">Today's deals</a></li>
            </ul>
          </div>
          <div class="foot__col">
            <h3>Help</h3>
            <ul>
              <li><a href="#">Track your order</a></li>
              <li><a href="#">Shipping &amp; delivery</a></li>
              <li><a href="#">Returns &amp; refunds</a></li>
              <li><a href="#">Size guides</a></li>
              <li><a href="#">Contact support</a></li>
            </ul>
          </div>
          <div class="foot__col">
            <h3>Company</h3>
            <ul>
              <li><a href="#">About Emporium</a></li>
              <li><a href="#">Careers</a></li>
              <li><a href="#">Sustainability</a></li>
              <li><a href="#">Affiliates</a></li>
              <li><a href="#">Press</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="foot__bottom">
        <p>&copy; 2026 Emporium. All rights reserved. Free <a
            href="https://uicookies.com/free-html-website-templates/">Bootstrap templates</a> by uiCookies.</p>
        <ul class="foot__pay" aria-label="Accepted payment methods">
          <li>Visa</li>
          <li>Mastercard</li>
          <li>Amex</li>
          <li>PayPal</li>
          <li>Apple&nbsp;Pay</li>
        </ul>
      </div>
    </div>
  </footer>

  <!-- Cart drawer -->
  <div class="cart-overlay" data-cart-overlay hidden></div>
  <aside class="cart" id="cartDrawer" aria-label="Shopping cart" aria-modal="true" role="dialog" aria-hidden="true"
    tabindex="-1">
    <div class="cart__head">
      <h2 class="cart__title">Your cart <span data-cart-count-text>(0)</span></h2>
      <button type="button" class="cart__close" data-cart-close aria-label="Close cart">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>
    </div>
    <div class="cart__ship" data-ship-wrap>
      <p class="cart__shipmsg" data-ship-msg>Add <strong>$49.00</strong> more for free shipping</p>
      <div class="cart__shipbar"><span data-ship-bar style="width:0%"></span></div>
    </div>
    <ul class="cart__items" data-cart-items></ul>
    <div class="cart__empty" data-cart-empty>
      <p>Your cart is empty.</p>
      <button type="button" class="btn-emp btn-emp--ghost" data-cart-close>Start shopping</button>
    </div>
    <div class="cart__foot" data-cart-foot hidden>
      <div class="cart__subtotal">
        <span>Subtotal</span>
        <strong data-cart-subtotal>$0.00</strong>
      </div>
      <p class="cart__note">Shipping &amp; taxes calculated at checkout.</p>
      <button type="button" class="btn-emp btn-emp--primary btn-emp--block">Checkout</button>
      <button type="button" class="cart__continue" data-cart-close>Continue shopping</button>
    </div>
  </aside>

  <!-- Toasts -->
  <div class="toasts" data-toasts aria-live="polite" aria-atomic="false"></div>
