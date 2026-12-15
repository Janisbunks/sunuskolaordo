@if ($certificates->isNotEmpty())
  <section
    id="sertifikati"
    class="ds bg-cream text-base leading-normal"
    aria-labelledby="sertifikati-title"
    x-data="{
      progress: 100,
      atStart: true,
      atEnd: false,
      active: null,
      opener: null,
      step() {
        const card = this.$refs.track.querySelector('[data-cert]');
        return card ? card.getBoundingClientRect().width + 18 : 270;
      },
      update() {
        const track = this.$refs.track;
        const max = track.scrollWidth - track.clientWidth;
        const visible = track.scrollWidth ? track.clientWidth / track.scrollWidth : 1;
        const p = max > 0 ? track.scrollLeft / max : 1;
        this.progress = Math.max(visible, Math.min(1, visible + (1 - visible) * p)) * 100;
        this.atStart = track.scrollLeft <= 1;
        this.atEnd = track.scrollLeft >= max - 1;
      },
      scrollBy(direction) {
        this.$refs.track.scrollBy({ left: direction * this.step(), behavior: 'smooth' });
      },
      open(event, cert) {
        if (cert.pdf && window.matchMedia('(max-width: 767px)').matches) return;
        event.preventDefault();
        this.opener = event.currentTarget;
        this.active = cert;
        this.$refs.dialog.showModal();
      },
      close() {
        this.$refs.dialog.close();
      },
    }"
    x-init="$nextTick(() => update())"
    @resize.window.debounce.100ms="update()"
  >
    <div class="mx-auto flex max-w-site flex-col gap-7 px-6 py-20">
      <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-2.5">
          <x-ds.eyebrow>Izglītība</x-ds.eyebrow>
          <h2 id="sertifikati-title" class="m-0 font-serif text-[clamp(30px,3.4vw,40px)] font-bold leading-[1.1] text-ink">Diplomi un sertifikāti</h2>
        </div>
        <div class="flex items-center gap-2.5">
          <span class="mr-1.5 text-sm text-faint">{{ \App\View\Composers\ParMani::documentsLabel($certificates->count()) }}</span>
          <button
            type="button"
            class="flex h-[46px] w-[46px] cursor-pointer items-center justify-center rounded-full border-[1.5px] border-line-input bg-white text-ink hover:border-ink disabled:cursor-default disabled:opacity-40 disabled:hover:border-line-input"
            aria-label="Iepriekšējie sertifikāti"
            aria-controls="sertifikati-track"
            :disabled="atStart"
            @click="scrollBy(-1)"
          >
            <x-ds.icon name="chevron-left" size="18" />
          </button>
          <button
            type="button"
            class="flex h-[46px] w-[46px] cursor-pointer items-center justify-center rounded-full border-0 bg-ink text-white hover:bg-black disabled:cursor-default disabled:opacity-40 disabled:hover:bg-ink"
            aria-label="Nākamie sertifikāti"
            aria-controls="sertifikati-track"
            :disabled="atEnd"
            @click="scrollBy(1)"
          >
            <x-ds.icon name="chevron-right" size="18" />
          </button>
        </div>
      </div>

      <ul
        id="sertifikati-track"
        x-ref="track"
        class="m-0 flex list-none snap-x snap-mandatory gap-[18px] overflow-x-auto scroll-smooth p-0 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        @scroll.passive="update()"
      >
        @foreach ($certificates as $cert)
          <li class="relative flex-[0_0_250px] snap-start" data-cert>
            <a
              href="{{ $cert->url }}"
              target="_blank"
              rel="noopener"
              class="group flex flex-col gap-3 rounded-2xl text-body no-underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent"
              @click="open($event, {{ \Illuminate\Support\Js::from($cert->lightbox) }})"
            >
              <span class="flex h-[180px] items-center justify-center rounded-2xl bg-white p-[18px]">
                @if ($cert->preview)
                  <img
                    src="{{ $cert->preview }}"
                    alt=""
                    loading="lazy"
                    class="block max-h-full max-w-full object-contain shadow-[0_6px_16px_rgba(28,32,51,0.2)] transition-transform group-hover:-translate-y-0.5"
                  />
                @else
                  <span class="flex h-[140px] w-[110px] flex-col items-center justify-center gap-1.5 rounded bg-white text-xs font-bold text-[#8A8676] shadow-[0_6px_16px_rgba(28,32,51,0.15)]">
                    <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6" /></svg>
                    PDF
                  </span>
                @endif
              </span>
              <span class="flex flex-col">
                <strong class="text-[15px] leading-[1.3] text-ink group-hover:text-accent">{{ $cert->title }}</strong>
                @if ($cert->meta)
                  <span class="text-[13px] text-faint">{{ $cert->meta }}</span>
                @endif
                <span class="sr-only">{{ $cert->isPdf ? '(PDF)' : '(attēls)' }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>

      <div class="h-1 overflow-hidden rounded-full bg-[#EFE8DC]" aria-hidden="true">
        <span class="block h-full rounded-full bg-accent transition-[width] duration-200" :style="`width: ${progress}%`"></span>
      </div>
    </div>

    <dialog
      x-ref="dialog"
      class="m-auto h-[92vh] max-h-none w-[min(1100px,94vw)] max-w-none rounded-3xl border-0 bg-white p-0 text-body shadow-2xl backdrop:bg-ink/70"
      aria-labelledby="sertifikats-title"
      @click.self="close()"
      @close="active = null; opener && opener.focus()"
    >
      <div class="flex h-full flex-col">
        <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
          <h3 id="sertifikats-title" class="m-0 truncate font-serif text-lg font-bold text-ink" x-text="active?.title"></h3>
          <div class="flex shrink-0 items-center gap-2">
            <a :href="active?.url" target="_blank" rel="noopener" class="hidden h-10 items-center rounded-full px-4 text-sm font-semibold text-accent no-underline hover:bg-cream sm:flex">Atvērt jaunā cilnē</a>
            <button type="button" class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-cream text-ink hover:bg-line" aria-label="Aizvērt" @click="close()">
              <x-ds.icon name="x" size="20" />
            </button>
          </div>
        </div>
        <div class="flex min-h-0 flex-1 items-center justify-center bg-cream p-4">
          <template x-if="active && active.pdf">
            <iframe :src="active.url" :title="active.title" class="h-full w-full rounded-xl border-0 bg-white"></iframe>
          </template>
          <template x-if="active && !active.pdf">
            <img :src="active.url" :alt="active.title" class="block max-h-full max-w-full rounded-lg object-contain shadow-lg" />
          </template>
        </div>
      </div>
    </dialog>
  </section>
@endif
