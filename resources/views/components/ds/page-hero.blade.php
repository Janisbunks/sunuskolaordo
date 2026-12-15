@props(['title', 'subtitle' => null, 'crumb' => null, 'trail' => [], 'image' => null, 'photo' => 'default', 'focus' => '55% 22%', 'overlap' => false])

{{-- Global inner-page hero: photo + left gradient, breadcrumb, H1, subtitle (ordo-par-mani). --}}
<section class="ds relative overflow-hidden bg-[#2F3A2B] text-white">
  <picture>
    @if ($image)
      <img src="{{ $image }}" alt="" class="absolute inset-0 block h-full w-full object-cover" style="object-position: {{ $focus }}" loading="eager" fetchpriority="high" />
    @elseif ($photo === 'nodarbiba')
      <img src="@asset('images/backgrounds/bg-nodarbiba.jpg')" alt="" class="absolute inset-0 block h-full w-full object-cover" style="object-position: {{ $focus }}" loading="eager" fetchpriority="high" />
    @else
      <source srcset="@asset('images/backgrounds/bg-hero.jpg?as=webp')" type="image/webp" />
      <img src="@asset('images/backgrounds/bg-hero.jpg')" alt="" class="absolute inset-0 block h-full w-full object-cover" style="object-position: {{ $focus }}" loading="eager" fetchpriority="high" />
    @endif
  </picture>
  <div
    aria-hidden="true"
    class="absolute inset-0 bg-[linear-gradient(90deg,rgba(20,24,18,0.72)_0%,rgba(20,24,18,0.45)_45%,rgba(20,24,18,0.05)_80%)]"
  ></div>

  <div class="relative mx-auto flex max-w-site flex-col items-start gap-[18px] px-6 {{ $overlap ? 'pb-[140px] pt-24' : 'pb-28 pt-[104px]' }}">
    <nav aria-label="Ceļš" class="flex flex-wrap items-center gap-2 text-sm text-[#F1EEE6]">
      <a href="{{ home_url('/') }}" class="text-[#F1EEE6] no-underline hover:text-white hover:underline">Sākums</a>
      @foreach ($trail as $step)
        <x-ds.icon name="chevron-right" size="14" />
        <a href="{{ $step['url'] }}" class="text-[#F1EEE6] no-underline hover:text-white hover:underline">{{ $step['label'] }}</a>
      @endforeach
      <x-ds.icon name="chevron-right" size="14" />
      <span class="text-white" aria-current="page">{{ $crumb ?? $title }}</span>
    </nav>
    <h1 class="m-0 max-w-[900px] font-serif text-[clamp(40px,6vw,76px)] font-bold leading-[1.05] tracking-[-0.01em] text-white [overflow-wrap:anywhere]">{{ $title }}</h1>
    @if ($subtitle)
      <p class="m-0 max-w-[600px] text-[clamp(18px,2vw,22px)] leading-normal text-[#F6CDA9]">{{ $subtitle }}</p>
    @endif
  </div>
</section>
