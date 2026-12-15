<section
  id="kontakti"
  class="ds scroll-mt-4 bg-cream"
  aria-labelledby="formHeading"
  data-nodarbibas='@json($classSlugs ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS)'
  @if (! empty($currentClass)) data-current="{{ $currentClass }}" @endif
>
  <div class="mx-auto flex max-w-site flex-col items-center gap-12 px-6 py-28">
    <x-ds.heading
      id="formHeading"
      eyebrow="Sazināties"
      :title="is_singular('nodarbibas') ? 'Pieteikties nodarbībām' : 'Uzraksti man ziņu!'"
      intro="Sazinieties ar mani, lai noskaidrotu vairāk par suņu apmācības pakalpojumiem!"
      centered
    />

    <div class="ds-form w-full max-w-[880px] rounded-3xl border border-line bg-white p-[clamp(24px,4vw,48px)]">
      @if (is_single(59))
        {!! do_shortcode('[contact-form-7 id="6235fcd" title="Pieteikumu Forma Pamatpaklausibas nodarbibam"]') !!}
      @else
        {!! do_shortcode('[contact-form-7 id="1c40f1b" title="Pieteikumu Forma"]') !!}
      @endif
    </div>
  </div>
</section>
