<!-- Room Details Section Start -->
<div class="room-details">
  @if ($sliderImages->count() > 0)
    <div class="room-gallery-card mb-4">
      <div class="post-thumb-slider position-relative">
        <div class="slider-container main-slider">
          @foreach ($sliderImages as $slider)
            <div class="single-img">
              <a href="{{ $slider->image_url }}" class="main-img d-block">
                <img src="{{ $slider->image_url }}" alt="{{ __($roomType->name) }}">
              </a>
            </div>
          @endforeach
        </div>

        <div class="price-tag">
          <span class="price-val">{{ $general->cur_sym }}{{ number_format($roomType->fare, 2) }}</span>
          <small>/ {{ __('Night') }}</small>
        </div>

        @if ($sliderImages->count() > 1)
          <div class="dots-slider">
            @foreach ($sliderImages as $slider)
              <div class="single-dots">
                <img src="{{ $slider->image_url }}" alt="{{ __($roomType->name) }}">
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  @endif

  <div class="room-overview-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
      <span class="room-detail-eyebrow">{{ $roomType->category }}</span>

      <div class="room-rating-pill">
        <div class="rating-inline">
          @for ($i = 1; $i <= 5; $i++)
            <i class="fas fa-star {{ $roomType->avgRating() >= $i ? 'active' : '' }}"></i>
          @endfor
        </div>
        <span class="rating-score">{{ number_format($roomType->avgRating() ?: 5, 1) }}</span>
        <span class="rating-count">({{ $roomType->roomReviews->count() }})</span>
      </div>
    </div>

    <h1 class="room-detail-title">{{ __($roomType->name) }}</h1>

    <div class="room-spec-grid mt-4">
      <div class="room-spec-tile">
        <span class="spec-icon"><i class="fas fa-bed"></i></span>
        <div>
          <strong>{{ $roomType->total_bed }}</strong>
          <span>@lang('Beds')</span>
        </div>
      </div>

      <div class="room-spec-tile">
        <span class="spec-icon"><i class="fas fa-bath"></i></span>
        <div>
          <strong>{{ $roomType->total_bath }}</strong>
          <span>@lang('Baths')</span>
        </div>
      </div>

      <div class="room-spec-tile">
        <span class="spec-icon"><i class="fas fa-user-friends"></i></span>
        <div>
          <strong>{{ $roomType->total_adult }}</strong>
          <span>@lang('Adults')</span>
        </div>
      </div>

      <div class="room-spec-tile">
        <span class="spec-icon"><i class="fas fa-child"></i></span>
        <div>
          <strong>{{ $roomType->total_child }}</strong>
          <span>@lang('Children')</span>
        </div>
      </div>
    </div>
  </div>

  <div class="room-details-tab">
    <ul class="nav nav-pills room-pill-tabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab--roomTescription" data-bs-toggle="tab"
          data-bs-target="#roomTescription" type="button" role="tab" aria-controls="roomTescription"
          aria-selected="true">
          <i class="fas fa-align-left me-1"></i>@lang('Overview')
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab--roomAmenities" data-bs-toggle="tab" data-bs-target="#roomAmenities"
          type="button" role="tab" aria-controls="roomAmenities" aria-selected="false">
          <i class="fas fa-concierge-bell me-1"></i>@lang('Amenities')
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab--roomBeds" data-bs-toggle="tab" data-bs-target="#roomBeds" type="button"
          role="tab" aria-controls="roomBeds" aria-selected="false">
          <i class="fas fa-bed me-1"></i>@lang('Bed Types')
        </button>
      </li>
      @if ($roomType->complements && $roomType->complements->count() > 0)
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab--roomComplements" data-bs-toggle="tab" data-bs-target="#roomComplements"
            type="button" role="tab" aria-controls="roomComplements" aria-selected="false">
            <i class="fas fa-gift me-1"></i>@lang('Complements')
          </button>
        </li>
      @endif
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab--roomReviews" data-bs-toggle="tab" data-bs-target="#roomReviews"
          type="button" role="tab" aria-controls="roomReviews" aria-selected="false">
          <i class="fas fa-star me-1"></i>@lang('Reviews')
          <span class="tab-count">{{ $roomType->roomReviews->count() }}</span>
        </button>
      </li>
    </ul>

    <div class="tab-content room-tab-panel">
      <div class="tab-pane fade show active" id="roomTescription" role="tabpanel"
        aria-labelledby="tab--roomTescription" tabindex="0">
        <h5 class="tab-title">@lang('About This Stay')</h5>
        <div class="room-prose">
          {!! sanitizeHtml($roomType->description) !!}
        </div>
      </div>

      <div class="tab-pane fade" id="roomAmenities" role="tabpanel" aria-labelledby="tab--roomAmenities"
        tabindex="0">
        <h5 class="tab-title">@lang('Included Amenities')</h5>
        <div class="tab-items">
          @forelse ($roomType->amenities as $amenity)
            <span class="room-chip">
              @if ($amenity->image)
                <img src="{{ getImage($amenity->image) }}" alt="{{ $amenity->title }}" width="18" height="18">
              @elseif ($amenity->icon)
                {!! sanitizeHtml($amenity->icon) !!}
              @else
                <i class="fas fa-check-circle"></i>
              @endif
              <span>{{ $amenity->title }}</span>
            </span>
          @empty
            <p class="text-muted mb-0">@lang('No amenities listed.')</p>
          @endforelse
        </div>
      </div>

      <div class="tab-pane fade" id="roomBeds" role="tabpanel" aria-labelledby="tab--roomBeds" tabindex="0">
        <h5 class="tab-title">@lang('Bedding Configuration')</h5>
        <div class="tab-items">
          @forelse ($roomType->beds ?? [] as $item)
            <span class="room-chip">
              <i class="fas fa-bed"></i>
              <span>{{ $item }}</span>
            </span>
          @empty
            <p class="text-muted mb-0">@lang('No bed types listed.')</p>
          @endforelse
        </div>
      </div>

      @if ($roomType->complements && $roomType->complements->count() > 0)
        <div class="tab-pane fade" id="roomComplements" role="tabpanel" aria-labelledby="tab--roomComplements"
          tabindex="0">
          <h5 class="tab-title">@lang('Complimentary Perks')</h5>
          <div class="row g-3">
            @foreach ($roomType->complements as $complement)
              <div class="col-md-6">
                <div class="complement-card h-100">
                  <h6><i class="fas fa-sparkles me-2 text-primary"></i>{{ $complement->name }}</h6>
                  @if (is_array($complement->item))
                    <ul>
                      @foreach ($complement->item as $perk)
                        <li><i class="fas fa-check"></i><span>{{ $perk }}</span></li>
                      @endforeach
                    </ul>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      <div class="tab-pane fade" id="roomReviews" role="tabpanel" aria-labelledby="tab--roomReviews" tabindex="0">
        <h5 class="tab-title">@lang('Verified Guest Reviews')</h5>

        <div class="comment-area mt-3">
          @if ($roomType->roomReviews->count() > 0)
            <ul class="comment-list">
              @foreach ($roomType->roomReviews as $review)
                <li class="review-card">
                  <div class="d-flex align-items-start gap-3">
                    <div class="comment-user">
                      <img class="lazy" data-src="{{ profileImage($review->user?->image) }}" alt="{{ $review->user?->fullname ?? __('Guest') }}">
                    </div>

                    <div class="flex-grow-1">
                      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                        <div>
                          <h6 class="mb-0">{{ $review->user?->fullname ?? __('Guest') }}</h6>
                          <span class="comment-date">{{ showDateTime($review->created_at, 'd M Y') }}</span>
                        </div>
                        <div class="rating-inline">
                          @for ($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ (int) $review->rating >= $i ? 'active' : '' }}"></i>
                          @endfor
                        </div>
                      </div>
                      <p class="comment-text mb-0 mt-2">{{ $review->comment ?? $review->review ?? '' }}</p>
                    </div>
                  </div>
                </li>
              @endforeach
            </ul>
          @else
            <p class="text-muted mb-0">@lang('No reviews yet for this room.')</p>
          @endif

          @guest('web')
            <div class="review-login-prompt mt-3">
              <i class="fas fa-lock me-2 text-primary"></i>
              <span>@lang('Please') <a href="{{ route('user.login') }}">@lang('log in')</a> @lang('to leave a review after your stay.')</span>
            </div>
          @endguest
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Room Details Section End -->
