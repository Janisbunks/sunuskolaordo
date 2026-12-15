{{-- Global inner-page hero; data from App\View\Composers\Hero. --}}
<x-ds.page-hero
  :title="$hero->title"
  :subtitle="$hero->subtitle"
  :trail="$hero->trail"
  :image="$hero->image"
  :focus="$hero->focus"
/>

{{-- Legacy group dates for the basic obedience course (Options → pamatpaklausibas_nodarbibas). --}}
@if (is_single(59))
  @php
    $groups = array_filter(
      data_get(get_field('pamatpaklausibas_nodarbibas', 'option'), 'single_location') ?: [],
      fn ($group) => filled($group['title'] ?? null) || filled($group['date'] ?? null),
    );
  @endphp

  @if ($groups)
    <section class="ds bg-cream">
      <div class="mx-auto max-w-site px-6 py-16">
        <x-ds.eyebrow>Plānotās grupas</x-ds.eyebrow>
        <h2 class="mb-8 mt-3 font-serif text-[clamp(28px,3vw,36px)] font-bold leading-tight text-ink">
          Tuvākais pamatpaklausības kurss grupā
        </h2>

        <ul class="m-0 grid list-none gap-5 p-0 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($groups as $group)
            <li class="flex flex-col gap-3 rounded-2xl border border-line bg-white p-6">
              @if (! empty($group['title']))
                <p class="m-0 flex items-start gap-2 text-lg font-semibold text-ink">
                  <x-ds.icon name="map-pin" size="20" class="mt-1 shrink-0 text-accent" />
                  {{ $group['title'] }}
                </p>
              @endif
              @if (! empty($group['date']))
                <p class="m-0 flex items-center gap-2 text-muted">
                  <x-ds.icon name="clock" size="18" class="shrink-0" />
                  {{ $group['date'] }}
                </p>
              @endif
              @if (! empty($group['space']))
                <span class="w-fit rounded-full bg-accent-tint px-3 py-1 text-sm font-semibold text-accent-hover">{{ $group['space'] }}</span>
              @endif
              <div class="mt-auto pt-2">
                <x-ds.button href="#kontakti" size="md" arrow>Pieteikties</x-ds.button>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif
@endif
