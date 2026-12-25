@php
  $heroImageUrl = !empty($home->theme_version_static_image) ? getImage($home->theme_version_static_image) : null;
  $heroButtonUrl = (!empty($home->theme_version_static_button_url) && trim((string) $home->theme_version_static_button_url) !== '#')
      ? $home->theme_version_static_button_url
      : route('room.index');
  $rawVideoUrl = trim((string) ($home->theme_version_video_url ?? ''));
  $youtubeId = null;
  if ($rawVideoUrl !== '' && preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $rawVideoUrl, $matches)) {
      $youtubeId = $matches[1];
  }
@endphp

<div id="home--videoBg"
  class="w-100 bg-img-center d-flex align-items-center text-center has-dark-overlay hero-stage hero-stage-video show-{{ $themeVersion }}"
  @if ($heroImageUrl) style="background-image: url('{{ $heroImageUrl }}');" @endif>

  @if ($youtubeId)
    <div class="hero-video-bg" aria-hidden="true">
      <iframe
        src="https://www.youtube.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0&modestbranding=1&iv_load_policy=3&playsinline=1&disablekb=1"
        title="Background video"
        frameborder="0"
        allow="autoplay; encrypted-media; picture-in-picture"
        referrerpolicy="strict-origin-when-cross-origin"
        tabindex="-1"></iframe>
    </div>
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
