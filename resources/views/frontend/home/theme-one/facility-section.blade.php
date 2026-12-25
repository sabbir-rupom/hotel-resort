<section class="home facility-section-area section-bg section-padding">
  <div class="container a-container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="feature-left">
          <x-frontend.section-header
            :eyebrow="__($home->facility_section_title ?? 'Resort Facilities')"
            :title="__($home->facility_section_subtitle ?? 'Curated Amenities for Every Stay')"
            align="left"
            :withBorder="true"
            class="mb-4"
            data-reveal="up"
          />

          @if ($facilities->count() > 0)
            <ul class="feature-list">
              @foreach ($facilities as $facility)
                <li class="feature-list-item" data-reveal="left" data-reveal-delay="{{ 90 * $loop->iteration }}">
                  <div class="feature-icon">{!! sanitizeHtml($facility->icon) !!}</div>
                  <div class="feature-copy">
                    <h4>{{ __($facility->title) }}</h4>
                    <p>{{ __($facility->description) }}</p>
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>

      <div class="col-lg-6" data-reveal="zoom" data-reveal-delay="140">
        <div class="feature-img">
          <div class="feature-abs-con">
            <div class="f-inner">
              <i class="fas fa-star"></i>
              <p>@lang('Popular Features')</p>
            </div>
          </div>
          <img class="w-100 lazy" data-src="{{ getImage($home->facility_section_image ?? '') }}" alt="@lang('Facility Image')" />
        </div>
      </div>
    </div>
  </div>
</section>
