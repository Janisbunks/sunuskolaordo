@extends ('layouts.app')

@section ('before-content')
  @include ('sections.hero')
@endsection

@section ('content')

  @if (! have_posts())
    <x-alert type="warning">
      {!! __('Sorry, but the page you are trying to view does not exist.', 'radicle') !!}
    </x-alert>

  @endif
@endsection
