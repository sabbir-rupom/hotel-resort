@props([
    'rating' => 0,
    'max' => 5,
    'showScore' => false,
    'reviewCount' => null,
])

@php
  $numericRating = round((float) $rating, 1);
@endphp

<div {{ $attributes->merge(['class' => 'rating-inline']) }}
  aria-label="{{ $numericRating }} @lang('out of') {{ $max }} @lang('stars')">
  @for ($i = 1; $i <= $max; $i++)
    <i class="fas fa-star {{ $numericRating >= $i ? 'active' : '' }}"></i>
  @endfor

  @if ($showScore)
    <span class="rating-score ms-1">{{ number_format($numericRating ?: 5, 1) }}</span>
  @endif

  @if ($reviewCount !== null)
    <span class="rating-count">({{ $reviewCount }})</span>
  @endif
</div>
