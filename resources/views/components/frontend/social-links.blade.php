@props([
    'links',
    'listClass' => 'social-icons',
])

@if ($links && $links->count() > 0)
  <ul {{ $attributes->merge(['class' => $listClass]) }}>
    @foreach ($links as $link)
      <li>
        <a target="_blank" rel="noopener noreferrer" href="{{ $link->url }}"
          aria-label="{{ $link->title ?? __('Social link') }}">
          {!! sanitizeHtml($link->icon_html) !!}
        </a>
      </li>
    @endforeach
  </ul>
@endif
