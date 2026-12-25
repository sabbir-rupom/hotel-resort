@php
  $heroImageUrl = !empty($home->theme_version_static_image)
      ? getImage($home->theme_version_static_image)
      : (in_array($themeVersion, ['water', 'parallax'], true) ? Vite::asset('resources/images/login.jpg') : null);
  $heroButtonUrl = (!empty($home->theme_version_static_button_url) && trim((string) $home->theme_version_static_button_url) !== '#')
      ? $home->theme_version_static_button_url
      : route('room.index');
@endphp

<div id="home--{{ $themeVersion }}"
  class="w-100 bg-img-center d-flex align-items-center text-center has-dark-overlay hero-stage show-{{ $themeVersion }}"
  @if ($heroImageUrl) style="background-image: url('{{ $heroImageUrl }}');" @endif>

  @if ($themeVersion === 'particles')
    <div id="particles-js" class="hero-particles-layer" aria-hidden="true"></div>
  @endif

  <div class="container a-container hero-content-layer">
    <div class="slider-text mx-auto">
      <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="180ms">
        <span class="eyebrow-dot"></span>
        <span>{{ __($home->theme_version_static_title ?? 'Luxury Hospitality & Resort') }}</span>
      </div>
      <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="340ms">
        {{ __($home->theme_version_static_subtitle ?? 'Experience Timeless Comfort & Serene Stays') }}
      </h1>
      <div class="hero-cta-group wow animate__animated animate__fadeInUp" data-wow-delay="500ms">
        <a class="btn btn-primary btn-filled btn-hero" href="{{ $heroButtonUrl }}">
          <span>{{ __($home->theme_version_static_button_text ?? 'Explore Rooms') }}</span>
          <i class="fas fa-arrow-right"></i>
        </a>
        <a class="btn btn-outline-light btn-hero" href="{{ url('/contact') }}">
          <span>@lang('Contact Concierge')</span>
        </a>
      </div>
    </div>
  </div>

  <div class="hero-scroll-cue" aria-hidden="true">
    <span class="scroll-mouse"></span>
  </div>
</div>

@if ($themeVersion === 'particles')
  @push('script-vendor')
    <script src="{{ url('build/assets/vendor/particles/particles.js') }}"></script>
  @endpush
@endif

@if ($themeVersion === 'water')
  @push('script-vendor')
    <script src="{{ url('build/assets/vendor/jquery-ripples/ripple.js') }}"></script>
  @endpush
@endif
