@if ($navigation)
  <nav aria-label="Galvenā navigācija" class="hidden flex-1 justify-center nav:flex">
    <ul class="m-0 flex list-none items-center gap-6 p-0 text-[15px] font-medium lg:gap-8">
      @foreach ($navigation as $item)
        @if ($item->children)
          <li class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusin="sub = true" @focusout="sub = $el.contains($event.relatedTarget)">
            <a href="{{ $item->url }}" class="flex items-center gap-1 no-underline hover:text-accent {{ $item->active ? 'text-accent font-semibold' : 'text-body' }}" :aria-expanded="sub.toString()" aria-haspopup="true">
              {!! $item->label !!}
              <x-ds.icon name="chevron-down" size="14" />
            </a>
            {{-- Centring lives on the wrapper: x-transition sets an inline transform on the list, which would override -translate-x-1/2 and make it jump. --}}
            <div class="absolute left-1/2 top-full z-50 -translate-x-1/2">
              <ul
                x-show="sub"
                x-cloak
                x-transition.opacity.duration.150ms
                class="m-0 min-w-[240px] list-none rounded-2xl border border-line bg-white p-2 pt-2 shadow-[0_12px_32px_rgba(28,32,51,0.12)]"
              >
                @foreach ($item->children as $child)
                  <li>
                    <a href="{{ $child->url }}" class="block rounded-xl px-3.5 py-2.5 text-[15px] no-underline hover:bg-cream hover:text-accent {{ $child->active ? 'text-accent font-semibold' : 'text-body' }}">
                      {!! $child->label !!}
                    </a>
                  </li>
                @endforeach
              </ul>
            </div>
          </li>
        @else
          <li>
            <a href="{{ $item->url }}" class="no-underline hover:text-accent {{ $item->active ? 'text-accent font-semibold' : 'text-body' }}" @if ($item->active) aria-current="page" @endif>
              {!! $item->label !!}
            </a>
          </li>
        @endif
      @endforeach
    </ul>
  </nav>
@endif
