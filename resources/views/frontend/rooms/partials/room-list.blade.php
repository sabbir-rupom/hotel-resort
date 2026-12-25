@if (count($roomTypes) == 0)
  <div class="empty-rooms-card text-center">
    <div class="empty-rooms-icon">
      <i class="fas fa-bed"></i>
    </div>
    <h3>{{ __('No Rooms Match Your Filters') }}</h3>
    <p>{{ __('Try adjusting your price range, guest count, or amenity selections to explore available stays.') }}</p>
    <a href="{{ route('room.index') }}" class="btn btn-primary btn-filled mt-3">
      <span>@lang('Reset Filters')</span>
      <i class="fas fa-redo"></i>
    </a>
  </div>
@else
  <div class="rooms-toolbar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <p class="rooms-count mb-0">
      @lang('Showing') <strong>{{ $roomTypes->count() }}</strong>
      @if (method_exists($roomTypes, 'total'))
        @lang('of') <strong>{{ $roomTypes->total() }}</strong>
      @endif
      @lang('curated stays')
    </p>
  </div>

  <div class="row g-4">
    @foreach ($roomTypes as $room)
      <div class="col-md-6" data-reveal="up" data-reveal-delay="{{ 90 * (($loop->index % 2) + 1) }}">
        <article class="single-room h-100 d-flex flex-column">
          <div class="room-thumb">
            <a class="d-block h-100" href="{{ route('room.detail', $room->id) }}">
              <img class="lazy" data-src="{{ $room->featured_image }}" alt="{{ __($room->name) }}">
            </a>
            <span class="room-price">
              <span class="price-val">{{ $general->cur_sym }}{{ number_format($room->fare, 2) }}</span>
              <small>/ @lang('Night')</small>
            </span>
            <span class="room-cat-badge">{{ $room->category }}</span>
          </div>

          <div class="room-desc flex-grow-1 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="rating-inline" aria-label="{{ $room->avgRating() }} out of 5 stars">
                @for ($i = 1; $i <= 5; $i++)
                  <i class="fas fa-star {{ $room->avgRating() >= $i ? 'active' : '' }}"></i>
                @endfor
              </div>
              <span class="room-review-count">
                {{ $room->roomReviews->count() }} {{ $room->roomReviews->count() === 1 ? __('Review') : __('Reviews') }}
              </span>
            </div>

            <h4 class="room-title">
              <a href="{{ route('room.detail', $room->id) }}">{{ __($room->name) }}</a>
            </h4>

            <p class="description flex-grow-1">{{ fewWords(strip_tags((string) $room->description), 95) }}</p>

            <ul class="room-info">
              <li><i class="fas fa-bed"></i><span>{{ $room->total_bed }} @lang('Beds')</span></li>
              <li><i class="fas fa-bath"></i><span>{{ $room->total_bath }} @lang('Baths')</span></li>
              <li><i class="fas fa-users"></i><span>{{ $room->total_adult }} @lang('Guests')</span></li>
            </ul>
          </div>
        </article>
      </div>
    @endforeach
  </div>

  @if ($roomTypes->hasPages())
    <div class="mt-4 pagination-wrap d-flex justify-content-center">
      {{ paginateLinks($roomTypes) }}
    </div>
  @endif
@endif
