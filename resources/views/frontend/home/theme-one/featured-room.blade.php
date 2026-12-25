@if ($featuredRooms->count() > 0)
  <section class="home featured-room-area section-bg section-padding">
    <div class="container a-container">
      <div class="row align-items-end justify-content-between g-3 mb-5">
        <div class="col-lg-7" data-reveal="left">
          <x-frontend.section-header
            :eyebrow="__($home->room_section_title ?? $home->featured_room_section_title ?? 'Featured Rooms')"
            :title="__($home->room_section_subtitle ?? $home->featured_room_section_subtitle ?? 'Signature Rooms & Suites')"
            align="left"
            :withBorder="true"
            class="mb-0"
          />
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
            <x-frontend.room-card
              :room="$room"
              :currencySymbol="$general->cur_sym ?? '$'"
              :revealDelay="110 * (($loop->index % 3) + 1)"
            />
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
