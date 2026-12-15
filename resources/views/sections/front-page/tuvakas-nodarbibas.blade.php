@if ($groups->isNotEmpty())
  <section class="ds bg-white" aria-labelledby="tuvakas-nodarbibas-title">
    <div class="mx-auto flex max-w-site flex-col gap-8 px-6 py-[88px]">
      <div class="flex flex-wrap items-end justify-between gap-5">
        <div class="flex flex-col gap-3">
          <x-ds.eyebrow>Kalendārs</x-ds.eyebrow>
          <h2 id="tuvakas-nodarbibas-title" class="m-0 font-serif text-[clamp(32px,3.6vw,42px)] font-bold leading-[1.1] text-ink">Tuvākās nodarbības</h2>
        </div>
        <a href="#nodarbibas" class="flex items-center gap-2 text-[15px] font-semibold text-accent no-underline hover:text-accent-hover">
          Visas nodarbības
          <x-ds.icon name="arrow-right" size="16" />
        </a>
      </div>

      <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr))]">
        @foreach ($groups as $index => $group)
          <article class="flex gap-[18px] rounded-[20px] border border-line bg-white p-[22px] shadow-[0_4px_16px_rgba(28,32,51,0.05)]">
            <div
              class="flex h-20 w-[72px] flex-none flex-col items-center justify-center rounded-[14px] leading-none {{ $index === 0 ? 'bg-accent-tint text-accent-hover' : 'bg-cream text-ink' }}"
            >
              <span class="font-serif text-[32px] font-bold">{{ $group->day }}</span>
              <span class="mt-1 text-xs font-bold tracking-[0.1em]">{{ $group->month }}</span>
            </div>

            <div class="flex min-w-0 flex-auto flex-col gap-2.5">
              @if ($group->status === 'free')
                <span class="self-start rounded-full bg-cream px-2.5 py-[3px] text-xs font-bold text-ok">Brīvas vietas: {{ $group->left }}</span>
              @elseif ($group->status === 'last')
                <span class="self-start rounded-full bg-accent-tint px-2.5 py-[3px] text-xs font-bold text-accent-hover">Pēdējās vietas</span>
              @elseif ($group->status === 'full')
                <span class="self-start rounded-full bg-cream px-2.5 py-[3px] text-xs font-bold text-subtle">Grupa pilna</span>
              @endif

              <h3 class="m-0 font-serif text-xl font-bold leading-[1.25] text-ink">
                <a href="{{ $group->url }}" class="text-inherit no-underline hover:text-accent">{{ $group->title }}</a>
              </h3>

              <div class="flex flex-col gap-1 text-sm text-muted">
                @if ($group->location)
                  <span class="flex items-center gap-2"><x-ds.icon name="map-pin" size="15" class="text-accent" />{{ $group->location }}</span>
                @endif
                @if ($group->schedule)
                  <span class="flex items-center gap-2"><x-ds.icon name="clock" size="15" class="text-accent" />{{ $group->schedule }}</span>
                @endif
              </div>

              @if ($group->status === 'full')
                <x-ds.button :href="$group->applyUrl" variant="outline" size="sm" class="mt-1 self-start" data-nodarbiba-link>Rindā</x-ds.button>
              @else
                <x-ds.button :href="$group->applyUrl" size="sm" class="mt-1 self-start" data-nodarbiba-link>Pieteikties</x-ds.button>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endif
