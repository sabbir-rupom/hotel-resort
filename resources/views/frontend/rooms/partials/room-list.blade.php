@if (count($roomTypes) == 0)
  <x-frontend.empty-state
    icon="fas fa-bed"
    :title="__('No Rooms Match Your Filters')"
    :message="__('Try adjusting your price range, guest count, or amenity selections to explore available stays.')"
    :actionText="__('Reset Filters')"
    :actionUrl="route('room.index')"
  />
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
      <div class="col-md-6">
        <x-frontend.room-card
          :room="$room"
          :currencySymbol="$general->cur_sym ?? '$'"
          :showReviewCount="true"
          :revealDelay="90 * (($loop->index % 2) + 1)"
        />
      </div>
    @endforeach
  </div>

  @if ($roomTypes->hasPages())
    <div class="mt-4 pagination-wrap d-flex justify-content-center">
      {{ paginateLinks($roomTypes) }}
    </div>
  @endif
@endif
