@php
  $average = $summary['average'];
  $total = $summary['total'];
@endphp

<section id="ulasan" class="pt-gutter-xl border-t border-outline-variant flex flex-col gap-gutter-lg scroll-mt-24" aria-labelledby="ulasan-title">
  <div>
    <span class="font-label text-label-md text-primary uppercase tracking-wider">Penilaian Pembeli</span>
    <h2 id="ulasan-title" class="font-headline text-headline-lg text-on-surface mt-1">Ulasan &amp; Penilaian</h2>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <aside class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-md" aria-label="Ringkasan rating">
      <div class="flex items-center gap-gutter-md pb-gutter-md border-b border-outline-variant">
        <div class="flex items-baseline gap-1 tabular-nums">
          <span class="font-display text-headline-lg text-on-surface">{{ number_format($average, 1) }}</span>
          <span class="font-body text-body-md text-on-surface-variant">/ 5.0</span>
        </div>
        <div>
          <div class="flex items-center text-star" aria-label="{{ number_format($average, 1) }} dari 5 bintang">
            @for ($i = 1; $i <= 5; $i++)
              <span class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' {{ $i <= round($average) ? 1 : 0 }};" aria-hidden="true">star</span>
            @endfor
          </div>
          <span class="font-body text-body-md text-on-surface-variant">Berdasarkan {{ $total }} ulasan</span>
        </div>
      </div>

      <ul class="flex flex-col gap-2 list-unstyled ps-0 pl-0 mb-0">
        @foreach ($summary['distribution'] as $star => $count)
          <li class="flex items-center gap-3 tabular-nums">
            <span class="font-label text-label-md text-on-surface w-9">{{ $star }} &#9733;</span>
            <div class="flex-1 h-2.5 rounded-full bg-surface-container-low overflow-hidden">
              <div class="h-full bg-star rounded-full" style="width: {{ $total ? round($count / $total * 100) : 0 }}%"></div>
            </div>
            <span class="font-body text-body-md text-on-surface-variant w-7 text-right">{{ $count }}</span>
          </li>
        @endforeach
      </ul>
    </aside>

    <div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
      @if (session('review_success'))
        <div class="bg-primary-container text-on-primary-container border border-primary/20 rounded-xl px-4 py-3 font-label text-label-lg" role="status">
          {{ session('review_success') }}
        </div>
      @endif

      @auth
        <form method="POST" action="{{ route('products.reviews.store', $product->id) }}" novalidate
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
          @csrf
          <div>
            <h3 class="font-headline text-title-lg text-on-surface">{{ $ownReview ? 'Edit Ulasanmu' : 'Tulis Ulasan' }}</h3>
            <p class="font-body text-body-md text-on-surface-variant">
              {{ $ownReview ? 'Kamu sudah pernah mengulas produk ini. Perbarui penilaianmu kapan saja.' : 'Ceritakan pengalamanmu menikmati produk ini.' }}
            </p>
          </div>

          <div class="starpick" role="radiogroup" aria-label="Rating produk">
            @foreach ([5, 4, 3, 2, 1] as $star)
              <input type="radio" name="rating" id="rating-{{ $star }}" value="{{ $star }}" @checked((int) old('rating', $ownReview?->rating) === $star)>
              <label for="rating-{{ $star }}" title="{{ $star }} bintang"><span aria-hidden="true">&#9733;</span><span class="sr-only">{{ $star }} bintang</span></label>
            @endforeach
          </div>
          @error('rating')<p class="font-label text-label-md text-error">{{ $message }}</p>@enderror

          <label for="rev-comment" class="sr-only">Ulasan</label>
          <textarea id="rev-comment" name="comment" rows="3" maxlength="1000" required
            placeholder="Bagaimana rasa, tekstur, dan kemasannya?"
            class="w-full rounded-xl border border-outline-variant bg-surface-container-low/40 px-4 py-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">{{ old('comment', $ownReview?->comment) }}</textarea>
          @error('comment')<p class="font-label text-label-md text-error">{{ $message }}</p>@enderror

          <div>
            <button type="submit" class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-xl py-2.5 font-label text-label-lg transition-colors">
              {{ $ownReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
            </button>
          </div>
        </form>
      @else
        <div class="bg-surface-container-lowest border border-dashed border-primary/30 rounded-xl p-gutter-lg text-center flex flex-col items-center gap-3">
          <p class="font-body text-body-md text-on-surface-variant">Masuk terlebih dahulu untuk menulis ulasan produk ini.</p>
          <a href="{{ route('login') }}" class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-dark rounded-full px-gutter-xl py-2.5 font-label text-label-lg">
            Masuk untuk Mengulas
          </a>
        </div>
      @endauth

      @if ($reviews->isEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg text-center font-body text-body-md text-on-surface-variant">
          Belum ada ulasan. Jadilah yang pertama mengulas produk ini.
        </div>
      @else
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between gap-2 pb-gutter-sm border-b border-outline-variant">
            <h3 class="font-headline text-title-md text-on-surface">Daftar Ulasan Pembeli</h3>
            <span class="bg-primary-container text-on-primary-container px-3 py-1 rounded-full font-label text-label-sm tabular-nums">
              {{ $total }} ulasan
            </span>
          </div>

          <ul class="orca-reviews-scroll flex flex-col gap-3 list-unstyled ps-0 pl-0 mb-0" aria-label="Daftar ulasan produk">
            @foreach ($reviews as $review)
              <li class="bg-surface/70 border border-outline-variant rounded-xl p-4 flex flex-col gap-2.5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container font-label text-label-lg flex items-center justify-center shrink-0">
                      {{ $review->initials }}
                    </div>
                    <div class="min-w-0">
                      <div class="flex items-center gap-2 flex-wrap">
                        <strong class="font-title text-title-md text-on-surface">{{ $review->user->name }}</strong>
                        @if (auth()->id() === $review->user_id)
                          <span class="bg-frost-mint text-on-frost-mint px-2.5 py-0.5 rounded-full font-label text-label-sm">Ulasanmu</span>
                        @endif
                      </div>
                      <span class="font-body text-label-md text-on-surface-variant">{{ $review->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                    </div>
                  </div>
                  <div class="flex items-center text-star" aria-label="{{ $review->rating }} dari 5 bintang">
                    @for ($i = 1; $i <= 5; $i++)
                      <span class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' {{ $i <= $review->rating ? 1 : 0 }};" aria-hidden="true">star</span>
                    @endfor
                  </div>
                </div>
                <p class="font-body text-body-md text-on-surface-variant break-words mb-0">{{ $review->comment }}</p>
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>
  </div>
</section>
