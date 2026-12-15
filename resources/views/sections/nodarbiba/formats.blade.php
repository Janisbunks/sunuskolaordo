{{-- Format cards (e.g. Grupā / Individuāli). --}}
@if ($class->format->items->isNotEmpty())
  <section class="ds bg-white" aria-labelledby="formats-title">
    <div class="mx-auto flex max-w-[1000px] flex-col gap-7 px-6 py-24">
      <x-ds.heading id="formats-title" eyebrow="Formāts" :title="$class->format->title" centered />

      <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr))]">
        @foreach ($class->format->items as $card)
          <div class="flex flex-col gap-2.5 rounded-3xl bg-cream p-7">
            <strong class="font-serif text-[22px] text-ink">{{ $card['title'] }}</strong>
            @if (! empty($card['text']))
              <span class="text-[15px] text-muted">{!! nl2br(e($card['text'])) !!}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
