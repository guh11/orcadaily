@extends('layouts.customer')

@section('title', 'Promo & Deals')
@section('description', 'Flash sale, deal of the day, promo spesial, dan kode voucher aktif Orca Daily.')

@section('content')
  @php
    $rupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
    $starRate = fn ($average) => min(round($average * 20), 100) . '%';
  @endphp

  <section class="promo-hero">
    <div class="container">
      <span class="promo-hero__tag"><i class="bi bi-tag-fill" aria-hidden="true"></i> Penawaran Terbatas Orca Daily</span>
      <h1>Promo &amp; Penawaran Spesial Hari Ini</h1>
      <p>Lauk siap masak dan frozen food favorit dengan harga terbaik, paket hemat keluarga, serta voucher diskon aktif yang siap dipakai saat checkout.</p>
    </div>
  </section>

  <nav class="promo-anchors" aria-label="Navigasi bagian promo">
    <div class="container">
      <ul class="promo-anchors__list">
        <li><a class="promo-pill" href="#flash-sale"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>Flash Sale</a></li>
        <li><a class="promo-pill" href="#deal-of-the-day"><i class="bi bi-fire" aria-hidden="true"></i>Deal of the Day</a></li>
        <li><a class="promo-pill" href="#promo-spesial"><i class="bi bi-tag-fill" aria-hidden="true"></i>Promo Spesial</a></li>
        <li><a class="promo-pill" href="#kode-voucher"><i class="bi bi-ticket-perforated-fill" aria-hidden="true"></i>Kode Voucher</a></li>
      </ul>
    </div>
  </nav>

  <div class="promo-section--flush">
    @include('partials.flash-sale-exclusive', ['showEmpty' => true])
  </div>

  <section class="promo-section promo-section--tint" id="deal-of-the-day" aria-labelledby="deal-title">
    <div class="container">
      <div class="promo-head">
        <div class="promo-head__row">
          <span class="promo-head__icon"><i class="bi bi-fire" aria-hidden="true"></i></span>
          <h2 id="deal-title">Deal of the Day</h2>
        </div>
        <p>Penawaran eksklusif yang hanya berlaku hari ini.</p>
      </div>

      @if ($deals->isEmpty())
        <p class="promo-empty">Belum ada deal hari ini. Cek lagi besok ya.</p>
      @else
        <div class="row g-4">
          @foreach ($deals as $deal)
            <div class="col-lg-6">
              <article class="deal-card">
                <div class="deal-card__media">
                  <img src="{{ $deal->product->image_url }}" alt="{{ $deal->product->name }}" loading="lazy">
                  <span class="promo-tag">Deal Hari Ini</span>
                </div>
                <div class="deal-card__body">
                  <div>
                    <h3 class="deal-card__title"><a href="{{ route('products.show', $deal->product->id) }}">{{ $deal->product->name }}</a></h3>
                    <p class="deal-card__desc">{{ \Illuminate\Support\Str::limit($deal->product->description ?? $deal->title, 110) }}</p>
                    <div class="d-flex align-items-baseline flex-wrap gap-2">
                      <span class="promo-price">{{ $rupiah($deal->promo_price) }}</span>
                      <span class="price-was ms-0">{{ $rupiah($deal->original_price) }}</span>
                    </div>
                    <ul class="deal-card__perks">
                      <li>Hemat {{ $deal->discount_percent }}%</li>
                      <li>Berlaku hingga {{ $deal->end_date->locale('id')->translatedFormat('d M Y, H:i') }} WIB</li>
                      <li>Stok tersisa {{ $deal->remaining_stock }} pcs</li>
                    </ul>
                  </div>
                  <button type="button" class="btn-emp btn-emp--primary btn-emp--block"
                    data-add-to-cart data-id="promo-{{ $deal->id }}" data-name="{{ $deal->product->name }}"
                    data-price="{{ $deal->promo_price }}" data-img="{{ $deal->product->image_url }}">Ambil Penawaran</button>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="promo-section" id="promo-spesial" aria-labelledby="spesial-title">
    <div class="container">
      <div class="promo-head">
        <div class="promo-head__row">
          <span class="promo-head__icon"><i class="bi bi-tag-fill" aria-hidden="true"></i></span>
          <h2 id="spesial-title">Promo Spesial Minggu Ini</h2>
        </div>
        <p>Pilihan lauk dan sambal dengan harga lebih hemat.</p>
      </div>

      @if ($specials->isEmpty())
        <p class="promo-empty">Belum ada promo spesial yang aktif.</p>
      @else
        <div class="row g-4">
          @foreach ($specials as $promo)
            <div class="col-sm-6 col-lg-4">
              <article class="promo-card">
                <div class="promo-card__media">
                  <a href="{{ route('products.show', $promo->product->id) }}">
                    <img src="{{ $promo->product->image_url }}" alt="{{ $promo->product->name }}" loading="lazy">
                  </a>
                  <span class="promo-tag promo-tag--dark">Hemat {{ $promo->discount_percent }}%</span>
                </div>
                <div class="promo-card__body">
                  <span class="promo-card__cat">{{ $promo->product->category_name }}</span>
                  <h3 class="promo-card__title"><a href="{{ route('products.show', $promo->product->id) }}">{{ $promo->product->name }}</a></h3>
                  <div class="promo-card__rate">
                    @if ($promo->reviews_count)
                      <span class="stars" style="--rate: {{ $starRate($promo->reviews_avg_rating) }}" aria-hidden="true"></span>
                      <span>{{ number_format($promo->reviews_avg_rating, 1) }} ({{ $promo->reviews_count }})</span>
                    @else
                      <span>Belum ada ulasan</span>
                    @endif
                  </div>
                  <div class="d-flex align-items-baseline flex-wrap gap-2">
                    <span class="promo-price">{{ $rupiah($promo->promo_price) }}</span>
                    <span class="price-was ms-0">{{ $rupiah($promo->original_price) }}</span>
                  </div>
                </div>
                <div class="promo-card__actions">
                  <a href="{{ route('products.show', $promo->product->id) }}" class="btn-emp btn-emp--ghost">Lihat Detail</a>
                  <button type="button" class="btn-emp btn-emp--primary"
                    data-add-to-cart data-id="promo-{{ $promo->id }}" data-name="{{ $promo->product->name }}"
                    data-price="{{ $promo->promo_price }}" data-img="{{ $promo->product->image_url }}">+ Keranjang</button>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="promo-section promo-section--tint" id="kode-voucher" aria-labelledby="voucher-title">
    <div class="container">
      <div class="promo-head">
        <div class="promo-head__row">
          <span class="promo-head__icon"><i class="bi bi-ticket-perforated-fill" aria-hidden="true"></i></span>
          <h2 id="voucher-title">Daftar Kode Voucher Aktif</h2>
        </div>
        <p>Salin kode voucher dan gunakan saat checkout.</p>
      </div>

      @if ($vouchers->isEmpty())
        <p class="promo-empty">Belum ada voucher aktif saat ini.</p>
      @else
        <div class="row g-4">
          @foreach ($vouchers as $voucher)
            <div class="col-md-6 col-lg-4">
              <article class="ticket">
                <div class="ticket__inner">
                  <div>
                    <span class="ticket__kicker">{{ $voucher->discount_type === 'percentage' ? 'Voucher Belanja' : 'Potongan Langsung' }}</span>
                    <h3 class="ticket__title">{{ $voucher->label }}</h3>
                    <p class="ticket__desc">{{ $voucher->description }}</p>
                    <p class="ticket__meta">
                      @if ($voucher->min_purchase > 0)Min. belanja {{ $rupiah($voucher->min_purchase) }} • @endif
                      @if ($voucher->max_discount)Maks. potongan {{ $rupiah($voucher->max_discount) }} • @endif
                      Berlaku s/d {{ $voucher->valid_until->locale('id')->translatedFormat('d M Y') }} • Sisa {{ $voucher->remaining_quota }} kuota
                    </p>
                  </div>
                  <div class="ticket__foot">
                    <code class="ticket__code">{{ $voucher->code }}</code>
                    <button type="button" class="ticket__copy" data-copy-voucher="{{ $voucher->code }}">
                      <i class="bi bi-clipboard" data-copy-icon aria-hidden="true"></i>
                      <span data-copy-label>Salin Kode</span>
                    </button>
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
