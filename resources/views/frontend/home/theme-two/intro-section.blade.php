<section class="intro-section position-relative section-padding">
  <div class="container a-container">
    <div class="intro-wrap">
      <div class="intro-image-container">
        <img class="lazy f-big-image w-100" data-src="{{ getImage($home->intro_image ?? '') }}" alt="{{ __($home->intro_secondary_title ?? 'About Resort') }}">

        <div class="f-desc-card">
          @if (!empty($home->intro_primary_title))
            <span class="intro-card-eyebrow">{{ __($home->intro_primary_title) }}</span>
          @endif
          <h2>{{ __($home->intro_secondary_title ?? 'Elevated Stays Crafted Around You') }}</h2>
          <p>{{ __($home->intro_text ?? '') }}</p>
          <div class="line"></div>
        </div>
      </div>
    </div>
  </div>
</section>
