@if (isset($sliders) && $sliders->count() > 0)
  <div class="slider-container" id="homeBannerSlider">
    @foreach ($sliders as $slider)
      <div class="hero-slide-item">
        <div class="bg-img-center has-dark-overlay hero-stage"
          style="background-image: url('{{ getImage($slider->image) }}');">
          <x-frontend.hero-content
            :eyebrow="__($slider->title ?? ($home->theme_version_static_title ?? 'Luxury Hospitality'))"
            :title="__($slider->subtitle ?? ($home->theme_version_static_subtitle ?? 'Experience Timeless Comfort'))"
            :buttonText="__($slider->button_text ?? ($home->theme_version_static_button_text ?? 'Explore Rooms'))"
            :buttonUrl="$slider->button_url ?? null"
          />
        </div>
      </div>
    @endforeach
  </div>
@else
  @include('frontend.home.theme-one.banner-static')
@endif
