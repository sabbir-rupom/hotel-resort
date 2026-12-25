@if (isset($packages) && $packages->count() > 0)
  <section class="home featured-package-area section-padding">
    <div class="container a-container">
      <div class="row justify-content-center mb-5">
        <div class="col-lg-7 col-md-9" data-reveal="up">
          <div class="section-title text-center mb-0">
            <span class="title-top">{{ __($home->package_section_title ?? 'Featured Tour Packages') }}</span>
            <h1>{{ __($home->package_section_subtitle ?? 'Take a Look at Our Awesome Packages') }}</h1>
          </div>
        </div>
      </div>

      <div class="row g-4 justify-content-center">
        @foreach ($packages as $package)
          <div class="col-lg-4 col-md-6">
            <article class="package-showcase-card h-100 d-flex flex-column"
              data-reveal="pop" data-reveal-delay="{{ 110 * (($loop->index % 3) + 1) }}">
              @if (!empty($package->image))
                <div class="package-media">
                  <img class="lazy" data-src="{{ getImage($package->image) }}" alt="{{ __($package->title) }}">
                  <span class="package-serial-badge">{{ str_pad((string) ($package->serial ?: $loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="package-card-body flex-grow-1 d-flex flex-column">
                  <h4>{{ __($package->title) }}</h4>
                  <p class="flex-grow-1">{{ __($package->description) }}</p>
                </div>
              @else
                <div class="package-card-body package-card-icon-layout text-center flex-grow-1 d-flex flex-column align-items-center">
                  <span class="package-counter-ghost">{{ str_pad((string) ($package->serial ?: $loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                  <div class="package-icon-box">
                    {!! sanitizeHtml($package->icon ?: '<i class="fas fa-suitcase-rolling"></i>') !!}
                  </div>
                  <h4>{{ __($package->title) }}</h4>
                  <p class="flex-grow-1">{{ __($package->description) }}</p>
                </div>
              @endif
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
