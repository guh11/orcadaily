@if ($testimonials->isNotEmpty())
  <section class="max-w-7xl mx-auto px-gutter-lg py-section" aria-labelledby="testimoni-h">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
      <div>
        <span class="font-label text-label-md text-primary uppercase tracking-wider">Testimoni Pelanggan</span>
        <h2 id="testimoni-h" class="font-headline text-headline-lg text-on-surface mt-1">Kata Mereka Tentang Orca Daily</h2>
      </div>
      <a href="{{ route('products.index') }}" class="font-label text-label-lg text-primary hover:underline inline-flex items-center gap-1">
        <span>Jelajahi Menu</span>
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
      @foreach ($testimonials as $review)
        <figure class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
          <div>
            <div class="flex items-center gap-0.5 text-star mb-gutter-sm" aria-label="{{ $review->rating }} dari 5 bintang">
              @for ($i = 1; $i <= 5; $i++)
                <span class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' {{ $i <= $review->rating ? 1 : 0 }};" aria-hidden="true">star</span>
              @endfor
            </div>
            <blockquote class="font-body text-body-md text-on-surface leading-relaxed">
              &ldquo;{{ \Illuminate\Support\Str::limit($review->comment, 200) }}&rdquo;
            </blockquote>
          </div>

          <figcaption class="flex items-center gap-3 pt-gutter-sm border-t border-outline-variant">
            <div class="w-11 h-11 rounded-full bg-primary-container text-on-primary-container font-label text-label-lg flex items-center justify-center shrink-0">
              {{ $review->initials }}
            </div>
            <div class="min-w-0">
              <strong class="block font-title text-title-md text-on-surface truncate">{{ $review->user->name }}</strong>
              <a href="{{ route('products.show', $review->product_id) }}" class="font-label text-label-sm text-primary hover:underline truncate block">
                {{ $review->product->name }}
              </a>
            </div>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </section>
@endif
