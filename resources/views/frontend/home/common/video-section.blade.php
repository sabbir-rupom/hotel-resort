<section class="cta-section bg-img-center lazy has-dark-overlay"
  @if (!empty($home->theme_version_static_image)) data-bg="{{ getImage($home->theme_version_static_image) }}" @endif>
  <div class="container a-container">
    <div class="row align-items-center g-4">
      <div class="col-lg-9 col-md-8" data-reveal="left">
        <div class="cta-left-content">
          <span class="cta-eyebrow">{{ __($home->video_section_title ?? 'Resort Experience') }}</span>
          <h1>{{ __($home->video_section_subtitle ?? 'Immerse Yourself in Tranquility & Elegance') }}</h1>
          <a href="{{ $home->video_section_button_url ?? route('room.index') }}" class="btn btn-filled btn-primary btn-hero">
            <span>{{ __($home->video_section_button_text ?? 'Explore More') }}</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 text-md-end text-center" data-reveal="zoom" data-reveal-delay="180">
        <div class="video-icon">
          <a href="{{ $home->video_section_url ?? '#' }}" class="video-popup" aria-label="@lang('Play video')">
            <i class="fas fa-play"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
