@php
  $average = $summary['average'];
  $total = $summary['total'];
@endphp

<section class="reviews" id="ulasan" aria-labelledby="ulasan-title">
  <div class="section__head">
    <div>
      <p class="eyebrow">Ulasan Pembeli</p>
      <h2 class="section__title" id="ulasan-title">Ulasan &amp; Penilaian</h2>
    </div>
  </div>

  <div class="reviews__layout">
    <aside class="reviews__summary" aria-label="Ringkasan rating">
      <div class="revsum">
        <div class="revsum__score">
          <strong>{{ number_format($average, 1) }}</strong>
          <div>
            <small>/ 5.0</small><br>
            <span class="stars" style="--rate: {{ min(round($average * 20), 100) }}%" aria-label="{{ number_format($average, 1) }} dari 5 bintang"></span>
            <span class="revsum__based">Berdasarkan {{ $total }} ulasan</span>
          </div>
        </div>
        <ul class="revsum__bars">
          @foreach ($summary['distribution'] as $star => $count)
            <li>
              <span>{{ $star }} ★</span>
              <div class="revbar"><span style="width: {{ $total ? round($count / $total * 100) : 0 }}%"></span></div>
              <span>{{ $count }}</span>
            </li>
          @endforeach
        </ul>
      </div>
    </aside>

    <div class="reviews__main">
      @if (session('review_success'))
        <div class="rev-alert" role="status">{{ session('review_success') }}</div>
      @endif

      @auth
        <form class="rev-form" method="POST" action="{{ route('products.reviews.store', $product->id) }}" novalidate>
          @csrf
          <h3>{{ $ownReview ? 'Edit ulasanmu' : 'Tulis ulasan' }}</h3>
          <p class="rev-form__hint">
            {{ $ownReview ? 'Kamu sudah pernah mengulas produk ini. Perbarui penilaianmu kapan saja.' : 'Ceritakan pengalamanmu memakai produk ini.' }}
          </p>

          <div class="starpick" role="radiogroup" aria-label="Rating produk">
            @foreach ([5, 4, 3, 2, 1] as $star)
              <input type="radio" name="rating" id="rating-{{ $star }}" value="{{ $star }}" @checked((int) old('rating', $ownReview?->rating) === $star)>
              <label for="rating-{{ $star }}" title="{{ $star }} bintang"><span aria-hidden="true">★</span><span class="visually-hidden">{{ $star }} bintang</span></label>
            @endforeach
          </div>
          @error('rating')<p class="rev-form__error">{{ $message }}</p>@enderror

          <label for="rev-comment" class="visually-hidden">Ulasan</label>
          <textarea id="rev-comment" name="comment" rows="4" maxlength="1000" placeholder="Bagaimana rasa, tekstur, dan kemasannya?" required>{{ old('comment', $ownReview?->comment) }}</textarea>
          @error('comment')<p class="rev-form__error">{{ $message }}</p>@enderror

          <button type="submit" class="btn-emp btn-emp--primary mt-3">{{ $ownReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}</button>
        </form>
      @else
        <div class="rev-form__login">
          <p class="mb-3">Masuk terlebih dahulu untuk menulis ulasan produk ini.</p>
          <a href="{{ route('login') }}" class="btn-emp btn-emp--primary">Masuk untuk Mengulas</a>
        </div>
      @endauth

      @if ($reviews->isEmpty())
        <p class="promo-empty">Belum ada ulasan. Jadilah yang pertama mengulas produk ini.</p>
      @else
        <ul class="revlist">
          @foreach ($reviews as $review)
            <li class="rev">
              <div class="rev__head">
                <div class="rev__avatar" aria-hidden="true">{{ $review->initials }}</div>
                <div class="rev__meta">
                  <strong>{{ $review->user->name }}</strong>
                  <span class="rev__date">{{ $review->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                </div>
                @if (auth()->id() === $review->user_id)
                  <span class="rev__mine">Ulasanmu</span>
                @endif
                <span class="stars" style="--rate: {{ $review->rating * 20 }}%" aria-label="{{ $review->rating }} dari 5 bintang"></span>
              </div>
              <p class="rev__body">{{ $review->comment }}</p>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</section>
