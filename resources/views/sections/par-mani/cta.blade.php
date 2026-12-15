<section class="ds bg-white">
  <div class="mx-auto max-w-site px-6 py-24">
    <div class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-cream px-6 py-11 text-ink sm:px-12">
      <div class="min-w-0 flex-[1_1_380px]">
        <h2 class="m-0 font-serif text-[34px] font-bold leading-[1.2]">Uz tikšanos nodarbībās!</h2>
        <p class="mb-0 mt-2 text-base text-muted">
          Apskati nodarbību piedāvājumu vai uzraksti man — kopā atradīsim piemērotāko risinājumu Tavam sunim.
        </p>
      </div>
      <div class="flex flex-wrap gap-3">
        <x-ds.button :href="home_url('/#nodarbibas')" size="lg" arrow>Skatīt nodarbības</x-ds.button>
        <x-ds.button href="#kontakti" variant="outline" size="lg">Uzraksti man ziņu</x-ds.button>
      </div>
    </div>
  </div>
</section>
