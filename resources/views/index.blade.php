@extends ('layouts.app')

@section ('full-width', true)

@section ('before-content')
  <main id="main">
    @include ('sections.hero')

    <section class="ds bg-white" aria-label="Raksti">
      <div class="mx-auto flex max-w-site flex-col gap-12 px-6 py-24">
        @if ($articles->isNotEmpty())
          <div class="grid gap-7 [grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]">
            @foreach ($articles as $article)
              <x-ds.article-card :article="$article" />
            @endforeach
          </div>
        @else
          <p class="m-0 text-center text-muted">Pagaidām šeit nav neviena raksta.</p>
        @endif

        @if ($pagination)
          <nav aria-label="Lapas" class="flex flex-wrap items-center justify-center gap-2">
            @foreach ($pagination as $link)
              {!! $link !!}
            @endforeach
          </nav>
        @endif
      </div>
    </section>

    @include ('sections.kontakt-sekcija')
  </main>
@endsection
