@php
  $rupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
  $starRate = fn ($average) => min(round($average * 20), 100) . '%';
@endphp

@if ($featuredSale)
  @php
    $hero = $featuredSale;
    $heroProduct = $hero->product;
  @endphp
  <section class="flash" id="flash-sale" aria-labelledby="flash-title">
    <div class="container">
      <div class="flash__panel" data-promo-scope>
        <div class="row g-4 g-lg-0">
          <div class="col-lg-7 pe-lg-4">
            <div class="row g-4 align-items-center">
              <div class="col-md-6">
                <a href="{{ route('products.show', $heroProduct->id) }}" class="flash__media d-block">
                  <img src="{{ $heroProduct->image_url }}" alt="{{ $heroProduct->name }}" width="480" height="480">
                  <span class="flash__badge">FLASH SALE EKSKLUSIF</span>
                </a>
              </div>

              <div class="col-md-6">
                <p class="flash__kicker"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Flash Sale</p>
                <h2 class="flash__title" id="flash-title">
                  <a href="{{ route('products.show', $heroProduct->id) }}">{{ $heroProduct->name }}</a>
                </h2>

                <div class="flash__rating">
                  @if ($hero->reviews_count)
                    <span class="stars" style="--rate: {{ $starRate($hero->reviews_avg_rating) }}" aria-hidden="true"></span>
                    <span>{{ number_format($hero->reviews_avg_rating, 1) }} ({{ $hero->reviews_count }} ulasan)</span>
                  @else
                    <span>Belum ada ulasan</span>
                  @endif
                </div>

                @if ($heroProduct->description)
                  <p class="flash__desc">{{ $heroProduct->description }}</p>
                @endif

                <span class="flash__old">{{ $rupiah($hero->original_price) }}</span>
                <div class="flash__price-row">
                  <span class="flash__price">{{ $rupiah($hero->promo_price) }}</span>
                  <span class="flash__off">Hemat {{ $hero->discount_percent }}%</span>
                </div>

                <div class="cd" role="timer" aria-label="Batas waktu flash sale"
                  data-promo-countdown data-end="{{ $hero->end_date->timestamp * 1000 }}" data-now="{{ now()->timestamp * 1000 }}">
                  <span class="cd__unit"><b data-cd="hours">00</b><small>Jam</small></span>
                  <span class="cd__sep">:</span>
                  <span class="cd__unit"><b data-cd="minutes">00</b><small>Menit</small></span>
                  <span class="cd__sep">:</span>
                  <span class="cd__unit"><b data-cd="seconds">00</b><small>Detik</small></span>
                </div>

                <div class="flash__stock">
                  @if ($hero->flash_stock)
                    <div class="flash__bar" role="progressbar" aria-valuenow="{{ $hero->sold_percent }}" aria-valuemin="0" aria-valuemax="100">
                      <span style="width: {{ $hero->sold_percent }}%"></span>
                    </div>
                    <p><strong>{{ $hero->sold_count }} terjual</strong> • tersisa {{ $hero->remaining_stock }} pcs</p>
                  @else
                    <p>Tersisa <strong>{{ $hero->remaining_stock }} pcs</strong></p>
                  @endif
                </div>

                <button type="button" class="btn-emp btn-emp--primary btn-emp--block"
                  data-add-to-cart data-id="promo-{{ $hero->id }}" data-name="{{ $heroProduct->name }}"
                  data-price="{{ $hero->promo_price }}" data-img="{{ $heroProduct->image_url }}">
                  Beli Sekarang • {{ $rupiah($hero->promo_price) }}
                </button>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <aside class="flash__side" aria-label="Produk flash sale lainnya">
              <div class="flash__side-head">
                <h3>Produk Flash Sale Lainnya</h3>
                <span>{{ $otherSales->count() }} Item Aktif</span>
              </div>

              @forelse ($otherSales as $sale)
                <article class="flash-mini">
                  <a href="{{ route('products.show', $sale->product->id) }}">
                    <img src="{{ $sale->product->image_url }}" alt="{{ $sale->product->name }}" width="64" height="64" loading="lazy">
                  </a>
                  <div class="flash-mini__body">
                    <div class="flash-mini__meta">
                      <span class="flash-mini__off">-{{ $sale->discount_percent }}%</span>
                      <span>Sisa {{ $sale->remaining_stock }} pcs</span>
                    </div>
                    <h4 class="flash-mini__title">{{ $sale->product->name }}</h4>
                    <span class="flash-mini__price">{{ $rupiah($sale->promo_price) }}<s>{{ $rupiah($sale->original_price) }}</s></span>
                  </div>
                  <button type="button" class="flash-mini__btn"
                    data-add-to-cart data-id="promo-{{ $sale->id }}" data-name="{{ $sale->product->name }}"
                    data-price="{{ $sale->promo_price }}" data-img="{{ $sale->product->image_url }}">Beli</button>
                </article>
              @empty
                <p class="flash__empty">Belum ada flash sale lain yang aktif saat ini.</p>
              @endforelse
            </aside>
          </div>
        </div>
      </div>
    </div>
  </section>
@elseif (! empty($showEmpty))
  <section class="promo-section" id="flash-sale">
    <div class="container">
      <p class="promo-empty">Belum ada flash sale yang berlangsung. Pantau terus, penawaran baru segera hadir.</p>
    </div>
  </section>
@endif
