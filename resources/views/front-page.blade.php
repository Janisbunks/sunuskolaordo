@extends ('layouts.app')

@section ('full-width', true)

@section ('before-content')
  <main id="main">
  @include ('sections.front-page.hero')
  @include ('sections.front-page.tuvakas-nodarbibas')
  @include ('sections.front-page.main-content')
  @include ('sections.front-page.nodarbibas')
  @include ('sections.front-page.raksti')
  @include ('sections.front-page.atsauksmes')
  @include ('sections.kontakt-sekcija')
  </main>
@endsection
