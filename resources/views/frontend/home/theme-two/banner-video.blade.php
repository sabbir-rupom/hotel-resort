<div id="home--videoBg"
  class="w-100 bg-img-center d-flex align-items-center has-dark-overlay hero-stage hero-stage-two show-{{ $themeVersion }}"
  @if (!empty($home->theme_version_static_image)) style="background-image: url('{{ getImage($home->theme_version_static_image) }}');" @endif>

  @isset($home->theme_version_video_url)
    <div id="bgndVideo"
      data-property="{videoURL:'{{ $home->theme_version_video_url }}',containment:'#home--videoBg', quality:'large', autoPlay:true, loop:true, mute:true, opacity:1}">
    </div>
  @endisset

  <div class="container a-container">
    <div class="row">
      <div class="col-lg-8 col-md-10">
        <div class="slider-text text-start">
          <div class="small-text hero-eyebrow wow animate__animated animate__fadeInDown" data-wow-delay="200ms">
            <span class="eyebrow-dot"></span>
            <span>{{ __($general->site_name ?? 'Luxury Hospitality') }}</span>
          </div>
          <h1 class="wow animate__animated animate__fadeInUp" data-wow-delay="360ms">
            {{ __($home->theme_version_static_title ?? 'Discover Refined Hospitality') }}
          </h1>
          <h4 class="hero-subtitle wow animate__animated animate__fadeInUp" data-wow-delay="500ms">
            {{ __($home->theme_version_static_subtitle ?? 'Curated suites, serene resort escapes, and seamless booking.') }}
          </h4>
          <div class="hero-cta-group justify-content-start wow animate__animated animate__fadeInUp" data-wow-delay="640ms">
            <a class="btn btn-primary btn-filled btn-hero" href="{{ route('room.index') }}">
              <span>{{ __($home->theme_version_static_button_text ?? 'Explore Rooms') }}</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('script-vendor')
  <script src="{{ url('build/assets/vendor/jquery-YTPlayer/jquery.mb.YTPlayer.min.js') }}"></script>
@endpush

@push('css-vendor')
  <link href="{{ url('build/assets/vendor/jquery-YTPlayer/css/jquery.mb.YTPlayer.min.css') }}" rel="stylesheet">
@endpush
