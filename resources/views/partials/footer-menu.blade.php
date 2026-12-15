@if ($footerNav)
  <ul class="m-0 flex list-none flex-col gap-3 p-0">
    @foreach ($footerNav as $item)
      <li>
        <a class="text-muted no-underline hover:text-accent" href="{{ $item->url }}">{!! $item->label !!}</a>
      </li>
    @endforeach
  </ul>
@endif
