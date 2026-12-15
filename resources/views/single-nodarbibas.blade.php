@extends ('layouts.app')

@section ('full-width', true)

{{-- Class page (ordo-nodarbibas): every block is optional, see App\View\Composers\Nodarbiba. --}}
@section ('before-content')
  <main id="main">
    @include ('sections.hero')

    @while (have_posts())
      @php (the_post())
      @php ($freeText = trim(apply_filters('the_content', get_the_content())))

      <section class="ds bg-white">
        @include ('sections.nodarbiba.fakti')

        <div class="mx-auto flex max-w-site flex-wrap items-start gap-12 px-6 pb-24 pt-[72px]">
          <div class="flex min-w-0 flex-[999_1_560px] flex-col gap-14">
            @include ('sections.nodarbiba.grupas')
            @include ('sections.nodarbiba.saraksts')

            @if ($freeText !== '')
              <div class="ds-prose max-w-[680px]">{!! $freeText !!}</div>
            @endif
          </div>

          @include ('sections.nodarbiba.sanjosla')
        </div>
      </section>
    @endwhile

    @include ('sections.nodarbiba.norise')
    @include ('sections.nodarbiba.cenas')
    @include ('sections.nodarbiba.formats')
    @include ('sections.kontakt-sekcija')
  </main>
@endsection
