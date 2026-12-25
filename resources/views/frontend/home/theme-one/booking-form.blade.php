<section class="booking-section">
  <div class="container a-container">
    <div class="booking-form-wrap" data-reveal="up" data-reveal-delay="80">
      <form action="{{ route('room.index') }}" method="GET">
        <div class="row g-3 align-items-end">
          <div class="col-lg-4 col-md-6">
            <div class="input-wrap">
              <label for="date-range">@lang('Check-In / Check-Out')</label>
              <div class="input-icon-field">
                <input type="text" class="pick-daterange" placeholder="@lang('Select stay dates')" id="date-range" name="dates" readonly>
                <i class="far fa-calendar-alt"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="input-wrap">
              <label for="homeBedsOne">@lang('Beds')</label>
              <select name="beds" id="homeBedsOne" class="nice-select">
                <option selected value="">@lang('Any Beds')</option>
                @for ($i = 1; $i <= max(1, (int) $numOfBed); $i++)
                  <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? __('Bed') : __('Beds') }}</option>
                @endfor
              </select>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="input-wrap">
              <label for="homeBathsOne">@lang('Baths')</label>
              <select name="baths" id="homeBathsOne" class="nice-select">
                <option selected value="">@lang('Any Baths')</option>
                @for ($i = 1; $i <= max(1, (int) $numOfBath); $i++)
                  <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? __('Bath') : __('Baths') }}</option>
                @endfor
              </select>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="input-wrap">
              <label for="homeGuestsOne">@lang('Guests')</label>
              <select name="guests" id="homeGuestsOne" class="nice-select">
                <option selected value="">@lang('Any Guests')</option>
                @for ($i = 1; $i <= max(1, (int) $numOfGuest); $i++)
                  <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? __('Guest') : __('Guests') }}</option>
                @endfor
              </select>
            </div>
          </div>

          <div class="col-lg-2 col-md-12 col-sm-6">
            <div class="input-wrap">
              <button type="submit" class="btn btn-primary btn-filled btn-search-submit w-100">
                <span>@lang('Search')</span>
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
