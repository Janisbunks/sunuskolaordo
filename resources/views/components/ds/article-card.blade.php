@props(['article'])

{{-- Post card (homepage "Jaunākie raksti" + Raksti listing). Data: App\View\Composers\FrontPage::article(). --}}
<a
  href="{{ $article->url }}"
  {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-[20px] border border-[#ECE7DE] bg-white text-body no-underline hover:shadow-[0_8px_24px_rgba(28,32,51,0.07)]']) }}
>
  @if ($article->thumbnailId)
    {!! wp_get_attachment_image($article->thumbnailId, 'medium_large', false, ['class' => 'block aspect-[16/10] w-full object-cover', 'loading' => 'lazy', 'alt' => '']) !!}
  @else
    <span class="flex aspect-[16/10] flex-col items-center justify-center gap-2 bg-[#E9E4D8] text-[13px] text-[#8A8676]">
      <x-ds.icon name="image" size="28" stroke="1.6" />
    </span>
  @endif
  <span class="flex flex-1 flex-col gap-3 p-6">
    <span class="flex items-center gap-2.5 text-[13px] text-faint">
      <span class="rounded-full bg-accent-tint px-2.5 py-[3px] font-semibold text-accent-hover">Raksts</span>
      {{ $article->date }}
    </span>
    <span class="font-serif text-[22px] font-bold leading-[1.3] text-ink">{{ $article->title }}</span>
    <span class="text-[15px] text-subtle">{{ $article->excerpt }}</span>
    <span class="mt-auto flex items-center gap-1.5 text-sm font-semibold text-accent group-hover:text-accent-hover">
      Lasīt vairāk
      <x-ds.icon name="arrow-right" size="16" />
    </span>
  </span>
</a>
