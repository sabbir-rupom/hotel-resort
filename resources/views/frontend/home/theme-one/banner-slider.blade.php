@if (isset($sliders) && $sliders->count() > 0)
  <div class="slider-container" id="homeBannerSlider">
    @foreach ($sliders as $slider)
      @php
        $slideBtnUrl = (!empty($slider->button_url) && trim((string) $slider->button_url) !== '#')
            ? $slider->button_url
            : route('room.index');
      @endphp
      <div class="hero-slide-item">
        <div class="bg-img-center has-dark-overlay hero-stage"
          style="background-image: url('{{ getImage($slider->image) }}');">
          <div class="container a-container hero-content-layer">
            <div class="slider-text text-center mx-auto">
              <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="180ms">
                <span class="eyebrow-dot"></span>
                <span>{{ __($slider->title ?? ($home->theme_version_static_title ?? 'Luxury Hospitality')) }}</span>
              </div>
              <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="340ms">
                {{ __($slider->subtitle ?? ($home->theme_version_static_subtitle ?? 'Experience Timeless Comfort')) }}
              </h1>
              <div class="hero-cta-group wow animate__animated animate__fadeInUp" data-wow-delay="500ms">
                <a class="btn btn-primary btn-filled btn-hero" href="{{ $slideBtnUrl }}">
                  <span>{{ __($slider->button_text ?? ($home->theme_version_static_button_text ?? 'Explore Rooms')) }}</span>
                  <i class="fas fa-arrow-right"></i>
                </a>
                <a class="btn btn-outline-light btn-hero" href="{{ url('/contact') }}">
                  <span>@lang('Contact Concierge')</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@else
  @include('frontend.home.theme-one.banner-static')
@endif
