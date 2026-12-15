@extends ('layouts.app')

@section ('before-content')
  @include ('sections.hero')
@endsection

@section ('content')

  @if (! have_posts())
    <x-alert type="warning"> {!! __('Sorry, no results were found.', 'radicle') !!} </x-alert>

    {!! get_search_form(false) !!}
  @endif

  @while (have_posts())
    @php (the_post())
    @include ('partials.content-search')
  @endwhile

  {!! get_the_posts_navigation() !!}
@endsection
