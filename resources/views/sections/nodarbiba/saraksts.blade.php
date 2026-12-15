{{-- Checklist (+ optional command chips and note). --}}
@if ($class->checklist->items->isNotEmpty() || $class->checklist->commands->isNotEmpty())
  <div class="flex flex-col gap-5">
    <div class="flex flex-col gap-3">
      <x-ds.eyebrow>{{ $class->checklist->eyebrow }}</x-ds.eyebrow>
      @if ($class->checklist->title)
        <h2 class="m-0 font-serif text-[clamp(30px,3.4vw,40px)] font-bold leading-[1.1] text-ink">{{ $class->checklist->title }}</h2>
      @endif
    </div>

    @if ($class->checklist->commands->isNotEmpty())
      <ul class="m-0 flex list-none flex-wrap gap-2.5 p-0" aria-label="Komandas">
        @foreach ($class->checklist->commands as $command)
          <li class="rounded-full bg-ink px-[18px] py-2.5 text-[15px] font-bold tracking-[0.04em] text-white">{{ $command }}</li>
        @endforeach
      </ul>
    @endif

    @if ($class->checklist->items->isNotEmpty())
      <ul class="m-0 grid list-none gap-3 p-0 [grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr))]">
        @foreach ($class->checklist->items as $item)
          <li class="flex items-start gap-3 rounded-2xl bg-cream px-[18px] py-4 text-base text-body">
            <x-ds.icon name="check" size="20" stroke="2.2" class="mt-0.5 text-accent" />
            {{ $item }}
          </li>
        @endforeach
      </ul>
    @endif

    @if ($class->checklist->note)
      <p class="m-0 text-[15px] text-subtle [&_a]:font-semibold [&_a]:text-accent hover:[&_a]:text-accent-hover">{!! wp_kses_post($class->checklist->note) !!}</p>
    @endif
  </div>
@endif
