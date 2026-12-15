@php
$timeline = [
    ['year' => '2013', 'text' => 'Sāku izglītoties kinoloģijā — pabeidzu Latvijas Kinoloģiskās federācijas kursus “Kinoloģijas pamati”.'],
    ['year' => '2017', 'text' => 'Suņu treneru apmācību kurss Igaunijā, ko organizē Norvēģijas suņu skola Nordic Dog Trainer School.'],
    ['year' => '2020', 'text' => 'Sāku praktizēt kā suņu apmācību trenere PetCity suņu skolā, kur ieguvu praktiskās zināšanas.'],
    ['year' => '2023', 'text' => 'Ar lielu prieku durvis vēra mana pašas suņu skola <strong class="text-accent">ORDO</strong>.'],
];
@endphp

<section class="ds bg-cream" aria-labelledby="par-mani-title">
  <div class="mx-auto flex max-w-site flex-wrap items-center gap-[72px] px-6 py-28">
    <div class="min-w-0 flex-[1_1_360px]">
      <picture>
        <source srcset="@asset('images/agnese.jpg?as=webp')" type="image/webp" />
        <img
          src="@asset('images/agnese.jpg')"
          alt="Agnese Bunka"
          class="block aspect-[4/5] w-full rounded-3xl object-cover"
          loading="lazy"
        />
      </picture>
    </div>

    <div class="flex min-w-0 flex-[1_1_440px] flex-col gap-5">
      <x-ds.eyebrow>Par mani</x-ds.eyebrow>
      <div>
        <h2 id="par-mani-title" class="m-0 font-serif text-[clamp(34px,4vw,48px)] font-bold leading-[1.1] text-ink">Agnese Bunka</h2>
        <p class="mb-0 mt-2 font-serif text-[22px] text-accent">Suņu uzvedības speciāliste un apmācību trenere</p>
      </div>
      <p class="m-0 text-muted">
        Mans vārds ir <strong class="text-ink">Agnese Bunka</strong>. Esmu suņu apmācību trenere un suņu uzvedības speciāliste. Suņu apmācību jomā darbojos jau ceturto gadu.
      </p>

      <ol class="m-0 ml-1.5 flex list-none flex-col border-l-2 border-[#F0E3D7] p-0">
        @foreach ($timeline as $step)
          <li class="relative flex gap-[18px] pl-[22px] {{ $loop->last ? '' : 'pb-[18px]' }}">
            <span class="absolute -left-[7px] top-1.5 block h-3 w-3 rounded-full bg-accent"></span>
            <span class="min-w-[48px] font-serif text-lg font-bold text-ink">{{ $step['year'] }}</span>
            <span class="text-[15px] text-muted">{!! $step['text'] !!}</span>
          </li>
        @endforeach
      </ol>

      <div class="mt-2">
        <x-ds.button :href="get_permalink(65)" variant="dark" arrow>Lasīt vairāk par mani</x-ds.button>
      </div>
    </div>
  </div>
</section>
