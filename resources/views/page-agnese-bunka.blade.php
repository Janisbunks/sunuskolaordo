@extends ('layouts.app')

@section ('full-width', true)

@section ('before-content')
  <main id="main">
    <x-ds.page-hero :title="get_the_title()" subtitle="Suņu uzvedības speciāliste un apmācību trenere" crumb="Par mani" focus="55% 22%" />
    @include ('sections.par-mani.stasts')
    @include ('sections.par-mani.sertifikati')
    @include ('sections.par-mani.cta')
    @include ('sections.kontakt-sekcija')
  </main>
@endsection
