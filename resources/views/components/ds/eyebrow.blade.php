@props(['centered' => false, 'light' => false])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2.5 text-[13px] font-semibold uppercase tracking-[0.12em] ' . ($light ? 'text-white' : 'text-accent')]) }}>
  <span class="block h-0.5 w-7 {{ $light ? 'bg-accent-light' : 'bg-accent' }}"></span>
  {{ $slot }}
  @if ($centered)
    <span class="block h-0.5 w-7 {{ $light ? 'bg-accent-light' : 'bg-accent' }}"></span>
  @endif
</div>
