{{-- Upcoming groups of this class (Options → "Tuvākās nodarbības"); group classes only. --}}
@if ($class->isGroup)
  @if ($class->groups->isNotEmpty())
    <div class="flex flex-col gap-5" aria-labelledby="grupas-title">
      <div class="flex flex-col gap-3">
        <x-ds.eyebrow>Tuvākās grupas</x-ds.eyebrow>
        <h2 id="grupas-title" class="m-0 font-serif text-[clamp(30px,3.4vw,40px)] font-bold leading-[1.1] text-ink">Izvēlies sev ērtāko grupu</h2>
      </div>

      <ul class="m-0 flex list-none flex-col gap-2.5 p-0">
        @foreach ($class->groups as $group)
          <li class="flex flex-wrap items-center gap-x-5 gap-y-3.5 rounded-[18px] bg-cream px-[18px] py-4">
            <span class="flex h-[68px] w-16 flex-none flex-col items-center justify-center rounded-xl bg-white leading-none text-accent-hover">
              <span class="font-serif text-[22px] font-bold">{{ $group->day }}</span>
              <span class="mt-1 text-[11px] font-bold tracking-[0.1em]">{{ $group->month }}</span>
            </span>

            <span class="flex min-w-0 flex-[1_1_220px] flex-col gap-0.5">
              <strong class="text-[17px] text-ink">{{ $group->location ?: $class->title }}</strong>
              @if ($group->schedule)
                <span class="text-sm text-muted">{{ $group->schedule }}</span>
              @endif
            </span>

            @if ($group->status === 'free')
              <span class="flex-none rounded-full bg-white px-3 py-1 text-[13px] font-bold text-ok">Brīvas vietas: {{ $group->left }}</span>
            @elseif ($group->status === 'last')
              <span class="flex-none rounded-full bg-accent-tint px-3 py-1 text-[13px] font-bold text-accent-hover">Pēdējās vietas</span>
            @elseif ($group->status === 'full')
              <span class="flex-none rounded-full bg-white px-3 py-1 text-[13px] font-bold text-subtle">Grupa pilna</span>
            @endif

            @if ($group->status === 'full')
              <x-ds.button href="#kontakti" variant="outline" size="sm" class="h-11 flex-none">Rindā</x-ds.button>
            @else
              <x-ds.button href="#kontakti" size="sm" class="h-11 flex-none">Pieteikties</x-ds.button>
            @endif
          </li>
        @endforeach
      </ul>

      <p class="m-0 text-sm text-subtle">
        Neviens laiks neder? <a href="#kontakti" class="font-semibold text-accent hover:text-accent-hover">Piesakies gaidīšanas sarakstam</a> vai jautā par individuālām nodarbībām.
      </p>
    </div>
  @else
    <div class="flex flex-wrap items-center gap-x-7 gap-y-5 rounded-3xl border border-dashed border-[#D9CDBA] bg-cream p-7">
      <span class="flex h-[60px] w-[60px] flex-none items-center justify-center rounded-2xl bg-white text-accent">
        <x-ds.icon name="calendar" size="26" stroke="1.9" />
      </span>
      <div class="min-w-0 flex-[1_1_320px]">
        <h2 class="m-0 font-serif text-[22px] font-bold leading-[1.25] text-ink">Jaunas grupas vēl nav ieplānotas</h2>
        <p class="mb-0 mt-1 text-[15px] text-muted">Piesakies, un es paziņošu, tiklīdz būs zināmi nākamās grupas datumi.</p>
      </div>
      <x-ds.button href="#kontakti" variant="dark" size="sm" class="h-12 flex-none px-6 text-[15px]">Pieteikties gaidīšanas sarakstam</x-ds.button>
    </div>
  @endif
@endif
