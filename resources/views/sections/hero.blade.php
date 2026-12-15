{{-- Global inner-page hero; data from App\View\Composers\Hero. --}}
<x-ds.page-hero
  :title="$hero->title"
  :subtitle="$hero->subtitle"
  :trail="$hero->trail"
  :image="$hero->image"
  :photo="$hero->photo"
  :focus="$hero->focus"
  :overlap="$hero->overlap"
/>
