@php
  $heroImageUrl = !empty($home->theme_version_static_image) ? getImage($home->theme_version_static_image) : null;
  $heroButtonUrl = (!empty($home->theme_version_static_button_url) && trim((string) $home->theme_version_static_button_url) !== '#')
      ? $home->theme_version_static_button_url
      : route('room.index');
@endphp

<div id="home--{{ $themeVersion }}"
  class="w-100 bg-img-center d-flex align-items-center has-dark-overlay hero-stage hero-stage-two show-{{ $themeVersion }}"
  @if ($heroImageUrl) style="background-image: url('{{ $heroImageUrl }}');" @endif>
  <div class="container a-container">
    <div class="row align-items-center">
      <div class="col-lg-8 col-md-10">
        <div class="slider-text text-start">
          <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="180ms">
            <span class="eyebrow-dot"></span>
            <span>{{ __($general->site_name ?? 'Luxury Hospitality') }}</span>
          </div>
          <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="340ms">
            {{ __($home->theme_version_static_title ?? 'Discover Refined Hospitality') }}
          </h1>
          <h4 class="hero-subtitle wow animate__animated animate__fadeInUp" data-wow-delay="480ms">
            {{ __($home->theme_version_static_subtitle ?? 'Curated suites, serene resort escapes, and seamless booking.') }}
          </h4>
          <div class="hero-cta-group justify-content-start wow animate__animated animate__fadeInUp" data-wow-delay="620ms">
            <a class="btn btn-primary btn-filled btn-hero" href="{{ $heroButtonUrl }}">
              <span>{{ __($home->theme_version_static_button_text ?? 'Explore Rooms') }}</span>
              <i class="fas fa-arrow-right"></i>
            </a>
            <a class="btn btn-outline-light btn-hero" href="{{ url('/contact') }}">
              <span>@lang('Contact Us')</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-scroll-cue" aria-hidden="true">
    <span class="scroll-mouse"></span>
  </div>
</div>
