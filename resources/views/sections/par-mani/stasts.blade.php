@php($prose = 'text-muted [&_a]:text-accent [&_p]:m-0 [&_p+p]:mt-4 [&_strong]:text-ink')

<section class="ds bg-white" aria-labelledby="mans-stasts-title">
  <div class="mx-auto flex max-w-site flex-col gap-[72px] px-6 py-[104px]">
    <div class="flex flex-wrap items-center gap-16">
      <div class="min-w-0 max-w-[480px] flex-[1_1_380px]">
        <picture>
          <source srcset="@asset('images/agnese.jpg?as=webp')" type="image/webp" />
          <img src="@asset('images/agnese.jpg')" alt="Agnese Bunka" class="block aspect-[4/5] w-full rounded-3xl object-cover" loading="lazy" />
        </picture>
      </div>

      <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-5">
        <x-ds.eyebrow>Mans stāsts</x-ds.eyebrow>
        @if ($story->heading)
          <h2 id="mans-stasts-title" class="m-0 font-serif text-[clamp(34px,4vw,46px)] font-bold leading-[1.1] text-ink">{{ $story->heading }}</h2>
        @endif
        @if ($story->intro)
          <div class="{{ $prose }}">{!! $story->intro !!}</div>
        @endif
      </div>
    </div>

    @if ($story->quote)
      <blockquote class="m-0 flex flex-col items-center gap-4 rounded-3xl bg-cream px-[clamp(24px,6vw,96px)] py-12 text-center">
        <svg aria-hidden="true" width="36" height="36" viewBox="0 0 24 24" fill="#C2571B">
          <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2H4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .01-1 1.03V20c0 1 0 1 1 1zm12 0c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2h-4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z" />
        </svg>
        <p class="m-0 max-w-[760px] font-serif text-[clamp(24px,3vw,34px)] font-semibold italic leading-[1.3] text-ink">{{ $story->quote }}</p>
      </blockquote>
    @endif

    @if ($story->path || $story->method)
      <div class="grid gap-14 [grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr))]">
        @foreach ([[$story->pathHeading, $story->path], [$story->methodHeading, $story->method]] as [$heading, $text])
          @if ($text)
            <div class="flex flex-col gap-4">
              @if ($heading)
                <h3 class="m-0 font-serif text-[28px] font-bold leading-[1.2] text-ink">{{ $heading }}</h3>
              @endif
              <div class="{{ $prose }}">{!! $text !!}</div>
            </div>
          @endif
        @endforeach
      </div>
    @endif
  </div>
</section>
