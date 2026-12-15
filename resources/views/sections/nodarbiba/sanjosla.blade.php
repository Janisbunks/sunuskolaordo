{{-- Sidebar: booking card + "Citas nodarbības". Drops below the content on narrow screens. --}}
<aside class="flex min-w-0 flex-[1_1_320px] flex-col gap-5">
  <div class="flex flex-col gap-4 rounded-3xl bg-cream p-[26px]">
    <span class="font-serif text-[22px] font-bold text-ink">{{ $class->sidebar->title }}</span>

    @if ($class->sidebar->rows->isNotEmpty())
      <dl class="m-0 flex flex-col gap-2.5 text-[15px]">
        @foreach ($class->sidebar->rows as $row)
          <div class="flex justify-between gap-3 border-line-soft pb-2.5 [&:not(:last-child)]:border-b last:pb-0">
            <dt class="text-muted">{{ $row['label'] }}</dt>
            <dd class="m-0 text-right font-bold text-ink">{{ $row['value'] }}</dd>
          </div>
        @endforeach
      </dl>
    @endif

    @if ($class->sidebar->note)
      <p class="m-0 text-sm text-subtle">{{ $class->sidebar->note }}</p>
    @endif

    <x-ds.button href="#kontakti" size="md" arrow class="h-[52px] w-full">Pieteikties</x-ds.button>
    <a href="tel:+37129749708" class="flex items-center justify-center gap-2 text-[15px] font-semibold text-ink no-underline hover:text-accent">
      <x-ds.icon name="phone" size="16" />
      vai zvani 29 749 708
    </a>
  </div>

  @if ($class->otherClasses->isNotEmpty())
    <nav aria-label="Citas nodarbības" class="flex flex-col gap-1.5 rounded-3xl border border-line p-[22px]">
      <span class="mb-1.5 font-serif text-xl font-bold text-ink">Citas nodarbības</span>
      @foreach ($class->otherClasses as $other)
        <a href="{{ $other->url }}" class="flex items-center justify-between gap-3 rounded-xl px-3.5 py-3 text-[15px] font-medium text-body no-underline hover:bg-cream hover:text-accent [&:not(:nth-child(2))]:border-t [&:not(:nth-child(2))]:border-[#F1ECE3]">
          {{ $other->title }}
          <x-ds.icon name="chevron-right" size="16" class="text-accent" />
        </a>
      @endforeach
    </nav>
  @endif
</aside>
