@php
$email = trim((get_field('contact_information', 'option') ?: [])['email_address'] ?? '');
@endphp

<nav
  id="mobile-menu"
  aria-label="Mobilā navigācija"
  x-show="open"
  x-cloak
  x-transition:enter="transition ease-out duration-200"
  x-transition:enter-start="opacity-0 -translate-y-2"
  x-transition:enter-end="opacity-100 translate-y-0"
  x-transition:leave="transition ease-in duration-150"
  x-transition:leave-start="opacity-100 translate-y-0"
  x-transition:leave-end="opacity-0 -translate-y-2"
  class="absolute inset-x-0 top-full max-h-[calc(100vh-81px)] overflow-y-auto border-b border-line bg-white shadow-[0_12px_32px_rgba(28,32,51,0.10)] nav:hidden"
>
  <ul class="m-0 list-none px-6 py-3">
    @foreach ($navigation ?? [] as $item)
      <li class="border-b border-line last:border-b-0" @if ($item->children) x-data="{ sub: false }" @endif>
        @if ($item->children)
          <div class="flex items-center justify-between">
            <a href="{{ $item->url }}" class="flex min-h-[52px] flex-1 items-center text-base font-medium no-underline {{ $item->active ? 'text-accent font-semibold' : 'text-body' }}">{!! $item->label !!}</a>
            <button
              type="button"
              class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-xl text-ink"
              :aria-expanded="sub.toString()"
              aria-label="Rādīt apakšsadaļas: {{ wp_strip_all_tags($item->label) }}"
              @click="sub = !sub"
            >
              <x-ds.icon name="chevron-down" size="18" ::class="sub ? 'rotate-180' : ''" class="transition-transform" />
            </button>
          </div>
          <ul x-show="sub" x-cloak class="m-0 list-none pb-2 pl-4">
            @foreach ($item->children as $child)
              <li>
                <a href="{{ $child->url }}" class="flex min-h-[44px] items-center text-[15px] no-underline hover:text-accent {{ $child->active ? 'text-accent font-semibold' : 'text-muted' }}">{!! $child->label !!}</a>
              </li>
            @endforeach
          </ul>
        @else
          <a href="{{ $item->url }}" class="flex min-h-[52px] items-center text-base font-medium no-underline {{ $item->active ? 'text-accent font-semibold' : 'text-body' }}" @click="open = false">{!! $item->label !!}</a>
        @endif
      </li>
    @endforeach
    @if ($email)
      <li class="pt-3">
        <a href="mailto:{{ $email }}" class="flex min-h-[44px] items-center gap-2 text-[15px] text-subtle no-underline">
          <x-ds.icon name="mail" size="16" />{{ $email }}
        </a>
      </li>
    @endif
  </ul>
</nav>
