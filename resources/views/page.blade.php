@extends ('layouts.app')

@section ('before-content')
  @include ('sections.hero')
@endsection

@section ('content')
  @while (have_posts())
    @php (the_post())
    <div>
      <div>
        @thumbnail ('full')
      </div>
      <div>
        @includeFirst (['partials.content-page', 'partials.content'])
      </div>
    </div>
  @endwhile
@endsection

@section ('after-content')
  @include ('sections.kontakt-sekcija')
@endsection
