@if ($reviews->isNotEmpty())
  <section class="ds bg-white text-ink" aria-labelledby="atsauksmes-title">
    <div class="mx-auto flex max-w-site flex-col items-center gap-12 px-6 py-28">
      <x-ds.heading
        id="atsauksmes-title"
        eyebrow="Klientu atsauksmes"
        title="Atsauksmes"
        intro="Ko mūsu klienti saka par mūsu suņu apmācības pakalpojumiem un rezultātiem."
        centered
      />

      <div class="flex w-full max-w-[880px] items-center gap-5">
        @if ($reviews->count() > 1)
          <button
            type="button"
            class="ds-reviews-prev hidden h-[52px] w-[52px] flex-none cursor-pointer items-center justify-center rounded-full border border-line-dot bg-white text-ink hover:border-ink nav:flex"
            aria-label="Iepriekšējā atsauksme"
          >
            <x-ds.icon name="chevron-left" size="20" />
          </button>
        @endif

        <div class="swiper ds-reviews min-w-0 flex-auto">
          <div class="swiper-wrapper">
            @foreach ($reviews as $review)
              <figure class="swiper-slide m-0 flex !h-auto flex-col gap-5 rounded-3xl bg-cream p-[clamp(28px,4vw,48px)] text-body">
                <svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="#C2571B">
                  <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2H4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .01-1 1.03V20c0 1 0 1 1 1zm12 0c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2h-4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z" />
                </svg>
                @if ($review->headline)
                  <p class="m-0 font-serif text-[clamp(20px,2.2vw,26px)] font-semibold leading-[1.35] text-ink">{!! $review->headline !!}</p>
                @endif
                <blockquote class="m-0 flex flex-col gap-3 text-base leading-[1.7] text-muted">
                  @foreach ($review->body as $paragraph)
                    <p class="m-0">{!! $paragraph !!}</p>
                  @endforeach
                </blockquote>
                <figcaption class="mt-auto flex items-center gap-3 border-t border-line-soft pt-4 text-[15px] text-subtle">
                  <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-tint text-accent">
                    <x-ds.icon name="user" size="20" />
                  </span>
                  <strong class="text-ink">Klienta atsauksme</strong>
                </figcaption>
              </figure>
            @endforeach
          </div>
        </div>

        @if ($reviews->count() > 1)
          <button
            type="button"
            class="ds-reviews-next hidden h-[52px] w-[52px] flex-none cursor-pointer items-center justify-center rounded-full border border-line-dot bg-white text-ink hover:border-ink nav:flex"
            aria-label="Nākamā atsauksme"
          >
            <x-ds.icon name="chevron-right" size="20" />
          </button>
        @endif
      </div>

      @if ($reviews->count() > 1)
        <div class="ds-reviews-dots flex items-center justify-center gap-2.5"></div>
      @endif
    </div>
  </section>

  @push ('after-scripts')
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined' || !document.querySelector('.ds-reviews')) return;

        new Swiper('.ds-reviews', {
          slidesPerView: 1,
          spaceBetween: 24,
          loop: {{ $reviews->count() > 1 ? 'true' : 'false' }},
          autoHeight: true,
          a11y: { prevSlideMessage: 'Iepriekšējā atsauksme', nextSlideMessage: 'Nākamā atsauksme' },
          navigation: { prevEl: '.ds-reviews-prev', nextEl: '.ds-reviews-next' },
          pagination: {
            el: '.ds-reviews-dots',
            clickable: true,
            bulletClass: 'ds-dot',
            bulletActiveClass: 'ds-dot-active',
          },
        });
      });
    </script>
  @endpush
@endif
