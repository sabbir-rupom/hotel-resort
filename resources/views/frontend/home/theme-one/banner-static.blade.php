@php
  $heroImageUrl = !empty($home->theme_version_static_image)
      ? getImage($home->theme_version_static_image)
      : (in_array($themeVersion, ['water', 'parallax'], true) ? Vite::asset('resources/images/login.jpg') : null);
@endphp

<div id="home--{{ $themeVersion }}"
  class="w-100 bg-img-center d-flex align-items-center text-center has-dark-overlay hero-stage show-{{ $themeVersion }}"
  @if ($heroImageUrl) style="background-image: url('{{ $heroImageUrl }}');" @endif>

  @if ($themeVersion === 'particles')
    <div id="particles-js" class="hero-particles-layer" aria-hidden="true"></div>
  @endif

  <x-frontend.hero-content
    :eyebrow="__($home->theme_version_static_title ?? 'Luxury Hospitality & Resort')"
    :title="__($home->theme_version_static_subtitle ?? 'Experience Timeless Comfort & Serene Stays')"
    :buttonText="__($home->theme_version_static_button_text ?? 'Explore Rooms')"
    :buttonUrl="$home->theme_version_static_button_url ?? null"
    :showScrollCue="true"
  />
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
