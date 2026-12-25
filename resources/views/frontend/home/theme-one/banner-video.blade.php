@php
  $heroImageUrl = !empty($home->theme_version_static_image) ? getImage($home->theme_version_static_image) : null;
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

  <x-frontend.hero-content
    :eyebrow="__($home->theme_version_static_title ?? 'Luxury Hospitality & Resort')"
    :title="__($home->theme_version_static_subtitle ?? 'Experience Timeless Comfort & Serene Stays')"
    :buttonText="__($home->theme_version_static_button_text ?? 'Explore Rooms')"
    :buttonUrl="$home->theme_version_static_button_url ?? null"
    :showScrollCue="true"
  />
</div>
