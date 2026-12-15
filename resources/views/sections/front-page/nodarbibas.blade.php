<section id="nodarbibas" class="ds scroll-mt-4 bg-white" aria-labelledby="nodarbibas-title">
  <div class="mx-auto flex max-w-site flex-col gap-12 px-6 py-28">
    <x-ds.heading
      id="nodarbibas-title"
      eyebrow="Mūsu pakalpojumi"
      title="Nodarbību piedāvājums"
      intro="Profesionāla uz ētisku pieeju balstīta suņa aizbildņa izglītošana un suņa apmācība!"
      centered
    />

    @if ($classes->isNotEmpty())
      <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]">
        @foreach ($classes as $class)
          <a
            href="{{ $class->url }}"
            class="group flex flex-col gap-4 rounded-[20px] border border-cream bg-cream px-6 py-7 text-body no-underline hover:border-line hover:shadow-[0_8px_24px_rgba(28,32,51,0.07)]"
          >
            <span class="flex h-[52px] w-[52px] items-center justify-center rounded-[14px] bg-accent-tint text-accent [&_svg]:h-[26px] [&_svg]:w-[26px]">
              {!! $class->icon ?: '' !!}
            </span>
            <span class="font-serif text-[21px] font-bold leading-[1.25] text-ink">{{ $class->title }}</span>
            <span class="flex flex-grow flex-col gap-2 text-sm text-muted">
              @if ($class->description)
                <span>{{ $class->description }}</span>
              @endif
              @foreach ($class->facts as $fact)
                <span class="flex justify-between gap-4 border-t border-line-soft pt-2">
                  <span>{{ $fact['label'] }}</span>
                  <strong class="text-right text-ink">{{ $fact['value'] }}</strong>
                </span>
              @endforeach
            </span>
            <span class="flex items-center gap-1.5 text-sm font-semibold text-accent group-hover:text-accent-hover">
              Uzzināt vairāk
              <x-ds.icon name="arrow-right" size="16" class="group-hover:translate-x-0.5" />
            </span>
          </a>
        @endforeach
      </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-cream px-6 py-9 text-ink sm:px-10">
      <div class="min-w-0 flex-[1_1_380px]">
        <h3 class="m-0 font-serif text-[28px] font-bold leading-[1.2]">Vai vēlaties uzzināt vairāk?</h3>
        <p class="mb-0 mt-2 text-base text-muted">
          Ja Tev ir kādas šaubas par nodarbību piemērotību savam sunim, droši sazinies ar mani - izrunāsim visu un atradīsim īsto pieeju tieši Jums!
        </p>
      </div>
      <x-ds.button href="#kontakti" size="lg" arrow>Uzraksti man ziņu</x-ds.button>
    </div>
  </div>
</section>
