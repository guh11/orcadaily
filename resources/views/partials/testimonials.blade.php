@if ($testimonials->isNotEmpty())
  <section class="section" aria-labelledby="testimoni-h">
    <div class="container">
      <div class="section__head section__head--center">
        <div>
          <p class="eyebrow">Testimoni Pelanggan</p>
          <h2 class="section__title" id="testimoni-h">Kata mereka tentang Orca Daily</h2>
        </div>
      </div>
      <div class="tgrid">
        @foreach ($testimonials as $review)
          <figure class="tcard reveal">
            <div class="pcard__rate"><span class="stars" style="--rate: {{ $review->rating * 20 }}%" aria-label="{{ $review->rating }} dari 5 bintang"></span></div>
            <blockquote class="tcard__quote">“{{ \Illuminate\Support\Str::limit($review->comment, 220) }}”</blockquote>
            <figcaption class="tcard__who">
              <div class="tcard__avatar" aria-hidden="true">{{ $review->initials }}</div>
              <span>
                <strong>{{ $review->user->name }}</strong>
                <a href="{{ route('products.show', $review->product_id) }}" class="tcard__product">Ulasan untuk {{ $review->product->name }}</a>
              </span>
            </figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>
@endif
