{{-- Price cards (2–3, one highlighted). Single price → sidebar only. --}}
@if ($class->priceCards->items->isNotEmpty())
  <section class="ds bg-white" aria-labelledby="cenas-title">
    <div class="mx-auto flex max-w-[1000px] flex-col gap-8 px-6 py-24">
      <x-ds.heading id="cenas-title" eyebrow="Cenas" :title="$class->priceCards->title" centered />

      <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr))]">
        @foreach ($class->priceCards->items as $card)
          <div class="flex flex-col gap-3.5 rounded-3xl bg-cream p-8 {{ $card['highlight'] ? 'border-2 border-accent' : '' }}">
            @if (! empty($card['badge']))
              <span class="self-start rounded-full px-3 py-1 text-[13px] font-bold {{ $card['highlight'] ? 'bg-accent text-white' : 'bg-white text-ink' }}">{{ $card['badge'] }}</span>
            @endif
            <div class="flex items-baseline gap-2">
              <strong class="font-serif text-5xl leading-none text-ink">{{ $card['amount'] }}</strong>
              <span class="text-lg font-semibold text-ink">{{ $card['currency'] ?: 'EUR' }}</span>
            </div>
            @if (! empty($card['description']))
              <span class="text-[15px] text-muted">{{ $card['description'] }}</span>
            @endif
            <x-ds.button href="#kontakti" :variant="$card['highlight'] ? 'primary' : 'outline'" size="md" class="mt-auto w-full">{{ $card['button_label'] ?: 'Pieteikties' }}</x-ds.button>
          </div>
        @endforeach
      </div>

      @if ($class->priceCards->note)
        <p class="m-0 text-center text-[15px] text-subtle">{{ $class->priceCards->note }}</p>
      @endif
    </div>
  </section>
@endif
