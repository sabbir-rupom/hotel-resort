<div class="sidebar-wrap">
  <div class="widget room-filter-widget">
    <div class="filter-widget-header d-flex align-items-center justify-content-between">
      <h4 class="widget-title mb-0 pb-0 border-0">@lang('Filter Rooms')</h4>
      @if (request()->query())
        <a href="{{ route('room.index') }}" class="filter-reset-link">
          <i class="fas fa-undo-alt me-1"></i>@lang('Reset')
        </a>
      @endif
    </div>

    <form action="{{ route('room.index') }}" method="GET" class="filter-form">
      <div class="input-wrap mb-3">
        <label for="date-range">@lang('Check-In / Check-Out')</label>
        <div class="input-icon-field">
          <input type="text" placeholder="{{ __('Select stay dates') }}" id="date-range" class="pick-daterange" name="dates"
            value="{{ request()->input('dates') }}" readonly>
          <i class="far fa-calendar-alt"></i>
        </div>
      </div>

      <div class="row g-2 mb-3">
        <div class="col-6">
          <div class="input-wrap">
            <label for="filterBed">@lang('Beds')</label>
            <select class="nice-select" id="filterBed" name="bed">
              <option {{ empty(request()->input('bed')) ? 'selected' : '' }} value="">@lang('All')</option>
              @for ($i = 1; $i <= max(1, (int) $bedCount); $i++)
                <option value="{{ $i }}" {{ request()->input('bed') == $i ? 'selected' : '' }}>{{ $i }}+</option>
              @endfor
            </select>
          </div>
        </div>

        <div class="col-6">
          <div class="input-wrap">
            <label for="filterBath">@lang('Baths')</label>
            <select class="nice-select" id="filterBath" name="bath">
              <option {{ empty(request()->input('bath')) ? 'selected' : '' }} value="">@lang('All')</option>
              @for ($i = 1; $i <= max(1, (int) $bathCount); $i++)
                <option value="{{ $i }}" {{ request()->input('bath') == $i ? 'selected' : '' }}>{{ $i }}+</option>
              @endfor
            </select>
          </div>
        </div>

        <div class="col-6">
          <div class="input-wrap">
            <label for="filterGuest">@lang('Adults')</label>
            <select class="nice-select" id="filterGuest" name="guest">
              <option {{ empty(request()->input('guest')) ? 'selected' : '' }} value="">@lang('All')</option>
              @for ($i = 1; $i <= max(1, (int) $adultCount); $i++)
                <option value="{{ $i }}" {{ request()->input('guest') == $i ? 'selected' : '' }}>{{ $i }}+</option>
              @endfor
            </select>
          </div>
        </div>

        <div class="col-6">
          <div class="input-wrap">
            <label for="filterChild">@lang('Children')</label>
            <select class="nice-select" id="filterChild" name="child">
              <option {{ empty(request()->input('child')) ? 'selected' : '' }} value="">@lang('All')</option>
              @for ($i = 1; $i <= max(1, (int) $childCount); $i++)
                <option value="{{ $i }}" {{ request()->input('child') == $i ? 'selected' : '' }}>{{ $i }}+</option>
              @endfor
            </select>
          </div>
        </div>
      </div>

      <div class="input-wrap mb-3">
        <label for="filterSort">@lang('Sort By')</label>
        <select class="nice-select" id="filterSort" name="sort_by">
          <option
            {{ empty(request()->input('sort_by')) || request()->input('sort_by') == 'guest-desc' ? 'selected' : '' }}
            value="guest-desc">{{ __('Guest Capacity: High to Low') }}</option>
          <option {{ request()->input('sort_by') == 'price-asc' ? 'selected' : '' }} value="price-asc">
            {{ __('Price: Low to High') }}</option>
          <option {{ request()->input('sort_by') == 'price-desc' ? 'selected' : '' }} value="price-desc">
            {{ __('Price: High to Low') }}</option>
        </select>
      </div>

      <div class="filter-divider"></div>

      <div class="input-wrap price-filter-block mb-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <label class="mb-0">{{ __('Rent / Night') }} <span class="text-muted fw-normal">({{ $general->cur_text }})</span></label>
        </div>

        <div class="price-range-wrap">
          <x-ui.range-slider type="double" min="{{ $minFare }}" max="{{ $maxFare > 0 ? $maxFare : 100 }}"
            target=".price-amount.nice-input" minValue="{{ request()->input('min_range') ?? $minFare }}"
            maxValue="{{ request()->input('max_range') ?? ($maxFare > 0 ? $maxFare : 100) }}" id="stepRangeDouble" />
        </div>

        <div class="price-amount nice-input">
          <span class="price-pill">{{ $general->cur_sym }}<span class="min">{{ request()->input('min_range') ?? $minFare }}</span></span>
          <span class="price-sep">—</span>
          <span class="price-pill">{{ $general->cur_sym }}<span class="max">{{ request()->input('max_range') ?? ($maxFare > 0 ? $maxFare : 100) }}</span></span>
        </div>
      </div>

      @if ($amenities->count() > 0)
        <div class="filter-divider"></div>

        <div class="input-wrap amenities-filter-block mb-4">
          <label class="mb-2">@lang('Amenities')</label>
          <div class="checkboxes">
            @foreach ($amenities as $i => $item)
              @php
                $checked = in_array($item->id, request()->input('amenity') ?? []) ? 'checked' : false;
              @endphp
              <p class="amenity-check-row {{ $i >= 4 && !$checked ? 'show-more' : '' }}">
                <input type="checkbox" name="amenity[]" value="{{ $item->id }}" id="amenity{{ $i }}"
                  {{ $checked }}>
                <label for="amenity{{ $i }}">{{ __($item->title) }}</label>
              </p>
            @endforeach

            @if ($amenities->count() > 4)
              <div class="more-amenities mt-2">
                <a href="javascript:void(0)" class="toggle-view"
                  data-target=".checkboxes > p.show-more">
                  <span>@lang('More Amenities')</span>
                  <i class="fas fa-plus"></i>
                </a>
              </div>
            @endif
          </div>
        </div>
      @endif

      <button type="submit" class="btn btn-filled btn-primary btn-form w-100">
        <span>@lang('Apply Filters')</span>
        <i class="fas fa-sliders-h"></i>
      </button>
    </form>
  </div>
</div>
