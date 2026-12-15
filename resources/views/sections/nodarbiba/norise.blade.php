{{-- Steps ("Kā notiek…"), cream section; long text behind "Lasīt vairāk". --}}
@if ($class->steps->items->isNotEmpty())
  <section class="ds bg-cream" aria-labelledby="norise-title">
    <div class="mx-auto flex max-w-site flex-col gap-10 px-6 py-24">
      <x-ds.heading id="norise-title" :eyebrow="$class->steps->eyebrow" :title="$class->steps->title" centered />

      @php ($hasDetails = $class->steps->items->contains(fn ($step) => filled($step['details'] ?? null)))
      <ol class="m-0 grid list-none items-start gap-5 p-0 {{ $hasDetails ? '[grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]' : '[grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr))]' }}">
        @foreach ($class->steps->items as $index => $step)
          <li class="flex flex-col gap-3 rounded-[20px] bg-white px-6 py-7">
            <div class="flex items-center gap-3">
              <span class="flex h-11 min-w-[44px] flex-none items-center justify-center rounded-full bg-accent px-3 font-serif text-lg font-bold text-white">{{ $step['number'] ?: $index + 1 }}</span>
              @if (! empty($step['meta']))
                <span class="text-[13px] font-semibold text-faint">{{ $step['meta'] }}</span>
              @endif
            </div>
            <strong class="font-serif text-[21px] leading-[1.25] text-ink">{{ $step['title'] }}</strong>
            @if (! empty($step['summary']))
              <span class="text-[15px] text-muted">{{ $step['summary'] }}</span>
            @endif
            @if (! empty($step['details']))
              <details class="ds-more">
                <summary><span class="ds-more-open">Lasīt vairāk</span><span class="ds-more-close">Aizvērt</span></summary>
                <p class="mb-0 mt-3 border-t border-line pt-3 text-[15px] leading-[1.65] text-body">{!! nl2br(e($step['details'])) !!}</p>
              </details>
            @endif
          </li>
        @endforeach
      </ol>
    </div>
  </section>
@endif
