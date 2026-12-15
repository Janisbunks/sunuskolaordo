<section class="ds relative overflow-hidden bg-[#2F3A2B] text-white">
  <picture>
    <source srcset="@asset('images/backgrounds/bg-hero.jpg?as=webp')" type="image/webp" />
    <img
      src="@asset('images/backgrounds/bg-hero.jpg')"
      alt=""
      class="absolute inset-0 block h-full w-full object-cover object-[60%_40%]"
      loading="eager"
      fetchpriority="high"
    />
  </picture>
  <div
    aria-hidden="true"
    class="absolute inset-0 bg-[linear-gradient(90deg,rgba(20,24,18,0.72)_0%,rgba(20,24,18,0.45)_45%,rgba(20,24,18,0.05)_80%)]"
  ></div>

  <div class="relative mx-auto flex max-w-site flex-col items-start gap-[22px] px-6 pb-[136px] pt-32">
    <x-ds.eyebrow light>Suņu skola ORDO</x-ds.eyebrow>
    <h1 class="m-0 max-w-[680px] font-serif text-[clamp(42px,5.6vw,74px)] font-bold leading-[1.05] tracking-[-0.01em] text-white">
      Esi sveicināts suņu skolā ORDO!
    </h1>
    <p class="m-0 max-w-[540px] text-[clamp(18px,2vw,21px)] leading-normal text-[#F1EEE6]">
      Nodarbības Tev un Tavam mīlulim — no maza dinozaura kucēna uz gudru, pieaugušu suni!
    </p>
    <p class="m-0 font-serif text-xl italic text-[#F6CDA9]">Par saprastu un mīlētu suni!</p>
    <div class="mt-2.5 flex flex-wrap gap-3">
      <x-ds.button href="#nodarbibas" size="lg" arrow>Skatīt nodarbības</x-ds.button>
      <x-ds.button href="#kontakti" variant="white" size="lg">Uzraksti man ziņu</x-ds.button>
    </div>
  </div>
</section>
