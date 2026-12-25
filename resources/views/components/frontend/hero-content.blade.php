@props([
    'eyebrow' => 'Luxury Hospitality & Resort',
    'title' => 'Experience Timeless Comfort & Serene Stays',
    'subtitle' => null,
    'buttonText' => 'Explore Rooms',
    'buttonUrl' => null,
    'secondaryText' => null,
    'secondaryUrl' => null,
    'align' => 'center',
    'showScrollCue' => false,
])

@php
  $primaryUrl = (!empty($buttonUrl) && trim((string) $buttonUrl) !== '#')
      ? $buttonUrl
      : route('room.index');
  $secondaryHref = $secondaryUrl ?: url('/contact');
  $secondaryLabel = $secondaryText ?: __('Contact Concierge');
  $textAlign = $align === 'left' ? 'text-start' : 'text-center mx-auto';
  $ctaAlign = $align === 'left' ? 'justify-content-start' : 'justify-content-center';
@endphp

<div class="container a-container hero-content-layer">
  <div class="slider-text {{ $textAlign }}">
    @if ($eyebrow)
      <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="180ms">
        <span class="eyebrow-dot"></span>
        <span>{{ $eyebrow }}</span>
      </div>
    @endif

    <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="340ms">
      {{ $title }}
    </h1>

    @if ($subtitle)
      <h4 class="hero-subtitle wow animate__animated animate__fadeInUp" data-wow-delay="440ms">
        {{ $subtitle }}
      </h4>
    @endif

    <div class="hero-cta-group {{ $ctaAlign }} wow animate__animated animate__fadeInUp" data-wow-delay="500ms">
      <a class="btn btn-primary btn-filled btn-hero" href="{{ $primaryUrl }}">
        <span>{{ $buttonText }}</span>
        <i class="fas fa-arrow-right"></i>
      </a>
      <a class="btn btn-outline-light btn-hero" href="{{ $secondaryHref }}">
        <span>{{ $secondaryLabel }}</span>
      </a>
    </div>
  </div>
</div>

@if ($showScrollCue)
  <div class="hero-scroll-cue" aria-hidden="true">
    <span class="scroll-mouse"></span>
  </div>
@endif
