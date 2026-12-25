@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'align' => 'center',
    'withBorder' => false,
    'headingTag' => 'h1',
])

@php
  $tag = in_array($headingTag, ['h1', 'h2', 'h3'], true) ? $headingTag : 'h1';
  $alignClass = $align === 'left' ? 'text-start' : 'text-center';
@endphp

<div {{ $attributes->merge(['class' => "section-title {$alignClass}"]) }}>
  @if ($eyebrow)
    <span class="title-top {{ $withBorder ? 'with-border' : '' }}">{{ $eyebrow }}</span>
  @endif

  <{{ $tag }}>{{ $title }}</{{ $tag }}>

  @if ($subtitle)
    <p>{{ $subtitle }}</p>
  @endif
</div>
