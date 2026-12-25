@props([
    'room',
    'currencySymbol' => null,
    'showReviewCount' => false,
    'revealDelay' => null,
])

@php
  $imageUrl = $room->featured_image ?? getImage($room->mainImage());
  $avg = $room->avgRating();
  $reviewCount = $room->relationLoaded('roomReviews') ? $room->roomReviews->count() : $room->roomReviews()->count();
@endphp

<article {{ $attributes->merge(['class' => 'single-room h-100 d-flex flex-column']) }}
  @if ($revealDelay !== null) data-reveal="up" data-reveal-delay="{{ $revealDelay }}" @endif>
  <div class="room-thumb">
    <a class="d-block h-100" href="{{ route('room.detail', $room->id) }}">
      <img class="lazy" data-src="{{ $imageUrl }}" alt="{{ __($room->name) }}">
    </a>
    <span class="room-price">
      <span class="price-val">
        @if ($currencySymbol)
          {{ $currencySymbol }}{{ number_format($room->fare, 2) }}
        @else
          {{ showAmount($room->fare) }}
        @endif
      </span>
      <small>/ @lang('Night')</small>
    </span>
    <span class="room-cat-badge">{{ $room->category }}</span>
  </div>

  <div class="room-desc flex-grow-1 d-flex flex-column">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
      <x-frontend.star-rating :rating="$avg" />
      @if ($showReviewCount)
        <span class="room-review-count">
          {{ $reviewCount }} {{ $reviewCount === 1 ? __('Review') : __('Reviews') }}
        </span>
      @endif
    </div>

    <h4 class="room-title">
      <a href="{{ route('room.detail', $room->id) }}">{{ __($room->name) }}</a>
    </h4>

    <p class="description flex-grow-1">{{ fewWords(strip_tags((string) $room->description), 95) }}</p>

    <ul class="room-info">
      <li><i class="fas fa-bed"></i><span>{{ $room->total_bed }} @lang('Beds')</span></li>
      <li><i class="fas fa-bath"></i><span>{{ $room->total_bath }} @lang('Baths')</span></li>
      <li><i class="fas fa-users"></i><span>{{ $room->total_adult }} @lang('Guests')</span></li>
    </ul>
  </div>
</article>
