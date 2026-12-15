@php
$contact = get_field('contact_information', 'option') ?: [];
$phone = trim($contact['phone_number'] ?? '');
$email = trim($contact['email_address'] ?? '');
$phoneHref = 'tel:' . (str_starts_with($phone, '+') ? '' : '+371') . preg_replace('/\D+/', '', $phone);
@endphp

<header class="ds relative z-40 border-b border-[#ECE7DE] bg-white" x-data="{ open: false }" @keydown.escape.window="open = false">
  <div class="mx-auto flex max-w-site items-center justify-between gap-6 px-6 py-3.5">
    <x-logo type="secondary" class="flex shrink-0 items-center [&_img]:block [&_img]:h-[52px] [&_img]:w-auto" />

    @include ('partials.navigation')

    <div class="flex items-center gap-4">
      @if ($email)
        <a href="mailto:{{ $email }}" class="hidden items-center gap-2 text-sm text-subtle no-underline hover:text-accent lg:flex">
          <x-ds.icon name="mail" size="16" />{{ $email }}
        </a>
      @endif
      @if ($phone)
        <a href="{{ $phoneHref }}" class="flex h-11 items-center gap-2 rounded-full bg-ink px-[18px] text-[15px] font-semibold text-white no-underline hover:bg-black hover:text-white">
          <x-ds.icon name="phone" size="16" />{{ $phone }}
        </a>
      @endif
      <button
        type="button"
        class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-xl border border-[#E2DDD3] bg-white text-ink nav:hidden"
        :aria-label="open ? 'Aizvērt izvēlni' : 'Atvērt izvēlni'"
        aria-label="Atvērt izvēlni"
        aria-controls="mobile-menu"
        :aria-expanded="open.toString()"
        @click="open = !open"
      >
        <x-ds.icon name="menu" size="20" x-show="!open" />
        <x-ds.icon name="x" size="20" x-show="open" x-cloak />
      </button>
    </div>
  </div>

  @include ('partials.mobile-menu')
</header>
