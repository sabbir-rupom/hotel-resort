@if ($featuredRooms->count() > 0)
  <section class="home featured-room-area section-bg section-padding">
    <div class="container a-container">
      <div class="row align-items-end justify-content-between g-3 mb-5">
        <div class="col-lg-7" data-reveal="left">
          <div class="section-title mb-0">
            <span class="title-top with-border">{{ __($home->featured_room_section_title ?? 'Featured Rooms') }}</span>
            <h1>{{ __($home->featured_room_section_subtitle ?? 'Signature Rooms & Suites') }}</h1>
          </div>
        </div>
        <div class="col-lg-5 text-lg-end" data-reveal="right" data-reveal-delay="100">
          <a href="{{ route('room.index') }}" class="btn btn-primary btn-filled">
            <span>@lang('View All Rooms')</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="row g-4">
        @foreach ($featuredRooms as $room)
          <div class="col-lg-4 col-md-6">
            <article class="single-room h-100 d-flex flex-column" data-reveal="up" data-reveal-delay="{{ 110 * (($loop->index % 3) + 1) }}">
              <div class="room-thumb">
                <a class="d-block" href="{{ route('room.detail', $room->id) }}">
                  <img class="lazy" data-src="{{ getImage($room->mainImage()) }}" alt="{{ __($room->name) }}">
                </a>
                <span class="room-price">{{ showAmount($room->fare) }}<small>/@lang('night')</small></span>
                <span class="room-cat-badge">{{ $room->category }}</span>
              </div>

              <div class="room-desc flex-grow-1 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <div class="rating-inline" aria-label="{{ $room->avgRating() }} out of 5 stars">
                    @for ($i = 1; $i <= 5; $i++)
                      <i class="fas fa-star {{ $room->avgRating() >= $i ? 'active' : '' }}"></i>
                    @endfor
                  </div>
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
    </div>
  </section>
@endif
