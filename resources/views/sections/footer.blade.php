@php
$contact = get_field('contact_information', 'option') ?: [];
$phone = trim($contact['phone_number'] ?? '');
$email = trim($contact['email_address'] ?? '');
$phoneHref = 'tel:' . (str_starts_with($phone, '+') ? '' : '+371') . preg_replace('/\D+/', '', $phone);
$socials = collect((get_field('social_profiles', 'option') ?: [])['social_profile'] ?? [])
    ->filter(fn ($profile) => ! empty($profile['social_profile_url']));
@endphp

<footer class="ds border-t border-line bg-white text-[15px] text-[#3F434D]">
  <div class="mx-auto flex max-w-site flex-col gap-14 px-6 pb-8 pt-20">
    <div class="flex flex-wrap gap-12">
      <div class="flex min-w-0 flex-[2_1_300px] flex-col gap-5">
        <x-logo type="secondary" class="self-start [&_img]:block [&_img]:h-[60px] [&_img]:w-auto" />
        <p class="m-0 max-w-[380px] leading-relaxed">Profesionāla, uz ētisku pieeju balstīta suņu saimnieku izglītošana un suņu apmācība, kas balstīta uz izpratni par suņu dabiskajām nepieciešamībām un psiholoģiju.</p>
        @if ($socials->isNotEmpty())
          <div class="flex gap-2.5">
            @foreach ($socials as $profile)
              @php($network = strtolower(trim($profile['social_profile_name'] ?? '')))
              <a
                href="{{ $profile['social_profile_url'] }}"
                target="_blank"
                rel="noopener"
                aria-label="{{ $profile['social_profile_name'] }}"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-line-input bg-white text-ink hover:border-accent hover:text-accent"
              >
                @if (in_array($network, ['instagram', 'facebook']))
                  <x-ds.icon :name="$network" size="18" />
                @else
                  <span class="h-[18px] w-[18px] [&_svg]:h-full [&_svg]:w-full">{!! $profile['svg_code'] !!}</span>
                @endif
              </a>
            @endforeach
          </div>
        @endif
      </div>

      <div class="flex flex-[1_1_160px] flex-col gap-3">
        <h2 class="m-0 mb-1 font-serif text-lg font-bold text-ink">Navigācija</h2>
        @include ('partials.footer-menu')
      </div>

      <div class="flex flex-[1_1_220px] flex-col gap-3">
        <h2 class="m-0 mb-1 font-serif text-lg font-bold text-ink">Kontakti</h2>
        @if ($phone)
          <a href="{{ $phoneHref }}" class="flex items-center gap-2.5 text-muted no-underline hover:text-accent"><x-ds.icon name="phone" size="16" />{{ $phone }}</a>
        @endif
        @if ($email)
          <a href="mailto:{{ $email }}" class="flex items-center gap-2.5 text-muted no-underline hover:text-accent"><x-ds.icon name="mail" size="16" />{{ $email }}</a>
        @endif
        <a href="https://maps.app.goo.gl/z5MnKEBE2C4nSeBU8" target="_blank" rel="noopener" class="flex items-start gap-2.5 text-muted no-underline hover:text-accent">
          <x-ds.icon name="map-pin" size="16" class="mt-1" />Vītolu iela 3-6, Salaspils, LV-2169
        </a>
      </div>

      <div class="flex flex-[1_1_220px] flex-col gap-1.5 text-[13px] text-subtle">
        <h2 class="m-0 mb-2.5 font-serif text-lg font-bold text-ink">Rekvizīti</h2>
        <span>SIA SUŅU SKOLA ORDO</span>
        <span>Reģ. nr. 40203476865</span>
        <span>Banka: AS Swedbank</span>
        <span>Konts: LV35HABA0551054540256</span>
        <span>SWIFT: HABALV22</span>
      </div>
    </div>

    <div class="flex flex-wrap justify-between gap-4 border-t border-line pt-6 text-[13px] text-subtle">
      <span>© {{ date('Y') }} Suņu skola ORDO</span>
      <span class="flex gap-6">
        <a href="{{ get_permalink(52) }}" class="text-subtle no-underline hover:text-accent">Kontakti</a>
        <a href="{{ home_url('/distances-ligums/') }}" class="text-subtle no-underline hover:text-accent">Distances līgums</a>
      </span>
    </div>
  </div>
</footer>

{{-- Floating Cart Button --}}
@include ('partials.floating-cart')

{{-- Order Success Modal --}}
@if (isset($_GET['order_success']) && $_GET['order_success'] == '1')
  <div
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50"
    style="display: none"
  >
    <div
      x-show="show"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-90"
      x-transition:enter-end="opacity-100 scale-100"
      x-transition:leave="transition ease-in duration-200"
      x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-90"
      @click.away="show = false"
      class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 relative"
    >
      {{-- Close button --}}
      <button @click="show = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      {{-- Success Icon --}}
      <div class="flex justify-center mb-6">
        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center">
          <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
        </div>
      </div>

      {{-- Title --}}
      <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">Paldies!</h2>

      {{-- Message --}}
      <div class="text-center space-y-3 mb-8">
        <p class="text-lg text-gray-700">Jūsu pasūtījums ir veiksmīgi iesniegts!</p>
        <p class="text-gray-600">Rēķins ir nosūtīts uz jūsu e-pastu.</p>
        <p class="text-gray-600">Sazināsimies ar jums <strong class="text-emerald-600">1-2 darba dienu</strong> laikā, lai apstiprinātu pasūtījumu un piegādes detaļas.</p>
      </div>

      {{-- Action Buttons --}}
      <div class="space-y-3">
        <a
          href="{{ url('/produkti') }}"
          class="block w-full bg-emerald-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-emerald-700 transition"
        >
          Turpināt Iepirkties
        </a>
        <button
          @click="show = false"
          class="block w-full bg-gray-100 text-gray-700 text-center py-3 rounded-xl font-semibold hover:bg-gray-200 transition"
        >
          Aizvērt
        </button>
      </div>
    </div>
  </div>
@endif
