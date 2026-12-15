{{-- Facts strip overlapping the hero bottom (up to 4 facts + CTA). --}}
@if ($class->facts->isNotEmpty())
  <div class="mx-auto max-w-site px-6">
    <div class="relative -mt-[72px] flex flex-wrap items-stretch overflow-hidden rounded-3xl border border-line bg-white shadow-[0_18px_40px_rgba(28,32,51,0.10)]">
      @foreach ($class->facts as $fact)
        <div class="flex min-w-0 flex-[1_1_200px] items-center gap-3.5 border-line p-6 [&:not(:first-child)]:border-l max-[599px]:!border-l-0 max-[599px]:[&:not(:first-child)]:border-t">
          <span class="flex h-12 w-12 flex-none items-center justify-center rounded-[14px] bg-accent-tint text-accent">
            <x-ds.icon :name="$fact->icon" size="22" stroke="1.9" />
          </span>
          <span class="flex flex-col leading-[1.3]">
            @if ($fact->label)
              <span class="text-[13px] text-faint">{{ $fact->label }}</span>
            @endif
            <strong class="text-[17px] text-ink">{{ $fact->value }}</strong>
          </span>
        </div>
      @endforeach

      <div class="flex flex-[1_1_auto] items-center justify-center bg-cream px-6 py-5 sm:flex-[0_1_auto]">
        <x-ds.button href="#kontakti" size="md" arrow class="h-[52px] w-full whitespace-nowrap sm:w-auto">{{ $class->ctaLabel }}</x-ds.button>
      </div>
    </div>
  </div>
@endif
