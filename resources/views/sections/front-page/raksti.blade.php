@if ($articles->isNotEmpty())
  <section class="ds bg-cream" aria-labelledby="raksti-title">
    <div class="mx-auto flex max-w-site flex-col gap-12 px-6 py-28">
      <div class="flex flex-wrap items-end justify-between gap-6">
        <x-ds.heading
          id="raksti-title"
          eyebrow="Mūsu raksti"
          title="Jaunākie raksti"
          intro="Noderīgi padomi un informācija par suņu apmācību un uzvedību."
          class="max-w-[620px]"
        />
        <x-ds.button :href="$articlesUrl" variant="outline" arrow>Skatīt visus rakstus</x-ds.button>
      </div>

      <div class="grid gap-7 [grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]">
        @foreach ($articles as $article)
          <x-ds.article-card :article="$article" />
        @endforeach
      </div>
    </div>
  </section>
@endif
