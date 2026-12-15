@props(['eyebrow', 'title', 'intro' => null, 'centered' => false, 'id' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3.5 ' . ($centered ? 'items-center text-center' : '')]) }}>
  <x-ds.eyebrow :centered="$centered">{{ $eyebrow }}</x-ds.eyebrow>
  <h2 @if ($id) id="{{ $id }}" @endif class="m-0 font-serif text-[clamp(34px,4vw,48px)] font-bold leading-[1.1] text-ink">{{ $title }}</h2>
  @if ($intro)
    <p class="m-0 max-w-[620px] text-subtle">{{ $intro }}</p>
  @endif
</div>
