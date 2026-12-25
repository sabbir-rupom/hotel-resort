<section class="home welcome-section section-padding">
  <div class="container a-container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-reveal="left">
        <div class="welcome-img-card">
          <div class="tile-gallery">
            <img class="lazy w-100" data-src="{{ getImage($home->intro_image ?? '') }}" alt="{{ __($home->intro_primary_title ?? 'About Resort') }}">
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-reveal="right" data-reveal-delay="120">
        <div class="section-title mb-3">
          <span class="title-top with-border">{{ __($home->intro_primary_title ?? 'Welcome to Our Resort') }}</span>
          <h1>{{ __($home->intro_secondary_title ?? 'Where Refined Luxury Meets Warm Hospitality') }}</h1>
        </div>

        <p class="welcome-lead">
          {{ __($home->intro_text ?? '') }}
        </p>

        @if (count($counters) > 0)
          <div class="counter mt-4">
            <div class="row g-3">
              @foreach ($counters as $item)
                <div class="col-sm-4 col-6">
                  <div class="counter-box" data-reveal="pop" data-reveal-delay="{{ 100 * $loop->iteration }}">
                    <div class="counter-icon">
                      @if (!empty($item['image']))
                        <img src="{{ getImage($item['image']) }}" alt="{{ $item['title'] ?? 'Stat' }}" class="img-fluid">
                      @elseif (!empty($item['icon']))
                        {!! sanitizeHtml($item['icon']) !!}
                      @else
                        <i class="fas fa-award"></i>
                      @endif
                    </div>
                    <span class="counter-number">{{ $item['amount'] ?? 0 }}</span>
                    <p>{{ $item['title'] ?? '' }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
