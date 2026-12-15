@props (['href' => '#', 'variant' => 'primary', 'size' => 'md', 'arrow' => false])

@php
$variants = [
    'primary' => 'bg-accent text-white hover:bg-accent-hover hover:text-white',
    'dark' => 'bg-ink text-white hover:bg-black hover:text-white',
    'white' => 'bg-white text-ink hover:bg-cream hover:text-ink',
    'outline' => 'border-[1.5px] border-ink text-ink hover:bg-ink hover:text-white',
];
$sizes = [
    'lg' => 'h-[54px] px-7 text-base gap-2.5',
    'md' => 'h-[50px] px-6 text-[15px] gap-2.5',
    'sm' => 'h-[42px] px-5 text-sm gap-2',
];
@endphp

<a
  href="{{ $href }}"
  {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-full font-semibold no-underline ' . $variants[$variant] . ' ' . $sizes[$size]]) }}
>
  {{ $slot }}
  @if ($arrow)
    <x-ds.icon name="arrow-right" :size="$size === 'sm' ? 16 : 18" />
  @endif
</a>
