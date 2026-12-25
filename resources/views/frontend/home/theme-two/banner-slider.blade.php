@if ($sliders->count() > 0)
  <div class="slider-container" id="homeBannerSlider">
    @foreach ($sliders as $slider)
      <div class="bg-img-center has-dark-overlay hero-stage hero-stage-two" style="background-image: url('{{ getImage($slider->image) }}');">
        <div class="h-100 d-flex align-items-center">
          <div class="container a-container">
            <div class="row">
              <div class="col-lg-8 col-md-10">
                <div class="slider-text text-start">
                  <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="200ms">
                    <span class="eyebrow-dot"></span>
                    <span>{{ __($general->site_name ?? 'Luxury Hospitality') }}</span>
                  </div>
                  <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="360ms">
                    {{ __($slider->title ?? ($home->theme_version_static_title ?? 'Discover Refined Hospitality')) }}
                  </h1>
                  <h4 class="hero-subtitle wow animate__animated animate__fadeInUp" data-wow-delay="500ms">
                    {{ __($slider->subtitle ?? ($home->theme_version_static_subtitle ?? 'Curated suites and seamless booking.')) }}
                  </h4>
                  <div class="hero-cta-group justify-content-start wow animate__animated animate__fadeInUp" data-wow-delay="640ms">
                    <a class="btn btn-primary btn-filled btn-hero" href="{{ $slider->button_url ?? route('room.index') }}">
                      <span>{{ __($slider->button_text ?? ($home->theme_version_static_button_text ?? 'Explore Rooms')) }}</span>
                      <i class="fas fa-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@else
  @include('frontend.home.theme-two.banner-static')
@endif
