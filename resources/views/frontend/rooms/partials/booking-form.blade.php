<div class="sidebar-wrap booking-sidebar-sticky">
  <div class="widget booking-widget">
    <div class="booking-widget-header">
      <span class="booking-rate-label">@lang('Nightly Rate')</span>
      <div class="booking-rate-price">
        {{ $general->cur_sym }}{{ number_format($roomType->fare, 2) }}
        <small>/ {{ __('Night') }}</small>
      </div>
    </div>

    <div class="booking-widget-body">
      @if (!$userLoggedIn)
        <div class="booking-guest-notice mb-3">
          <i class="fas fa-info-circle"></i>
          <div>
            {{ __('Please') }} <a href="{{ route('user.login') }}">{{ __('sign in to your guest account') }}</a> {{ __('to complete your reservation.') }}
          </div>
        </div>
      @endif

      <form id="form--bookingRequest" class="need-validation" action="{{ route('user.room.booking.request') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
        <input type="hidden" id="roomPerNight" value="{{ $roomType->fare }}">

        <div class="input-wrap mb-3">
          <label for="date-range">@lang('Check-In / Check-Out')</label>
          <div class="input-icon-field">
            <input type="text" placeholder="{{ __('Select stay dates') }}" id="date-range" class="pick-daterange"
              name="dates" value="{{ request()->input('dates') }}" required readonly>
            <i class="far fa-calendar-alt"></i>
          </div>
          @error('dates')
            <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
          @enderror
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="input-wrap">
              <label for="input--night">@lang('Nights')</label>
              <div class="input-icon-field">
                <input type="text" placeholder="{{ __('Auto') }}" id="input--night" name="nights"
                  value="{{ old('nights') }}" readonly>
                <i class="fas fa-moon"></i>
              </div>
              @error('nights')
                <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="col-6">
            <div class="input-wrap">
              <label for="bookingRooms">@lang('Rooms')</label>
              <div class="input-icon-field">
                <input type="number" id="bookingRooms" min="1" placeholder="{{ __('Rooms') }}" name="rooms"
                  value="{{ old('rooms', 1) }}">
                <i class="fas fa-door-open"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="input-wrap">
              <label for="bookingGuests">@lang('Adults')</label>
              <div class="input-icon-field">
                @if ($roomType->total_adult > 0)
                  <input type="number" id="bookingGuests" min="1" max="{{ $roomType->total_adult }}"
                    data-maxguest="{{ $roomType->total_adult }}" placeholder="{{ __('Adults') }}" name="guests"
                    value="{{ old('guests', 1) }}" title="{{ __('Number of guests can not exceed room limit') }}" required>
                @else
                  <input type="number" id="bookingGuests" min="1" placeholder="{{ __('Adults') }}" name="guests"
                    value="{{ old('guests', 1) }}">
                @endif
                <i class="fas fa-users"></i>
              </div>
              @error('guests')
                <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="col-6">
            <div class="input-wrap">
              <label for="bookingChilds">@lang('Children')</label>
              <div class="input-icon-field">
                <input type="number" id="bookingChilds" min="0" placeholder="{{ __('Children') }}" name="childs"
                  value="{{ old('childs', 0) }}">
                <i class="fas fa-child"></i>
              </div>
            </div>
          </div>
        </div>

        @if ($userLoggedIn)
          <div class="booking-divider"></div>

          <div class="input-wrap mb-3">
            <label for="customerName">@lang('Guest Full Name')</label>
            <div class="input-icon-field">
              @auth('web')
                @php
                  $name = trim((Auth::guard('web')->user()->firstname ?? '') . ' ' . (Auth::guard('web')->user()->lastname ?? ''));
                @endphp
                <input type="text" id="customerName" placeholder="{{ __('Full Name') }}" name="customer_name"
                  value="{{ old('customer_name', $name) }}" required>
              @else
                <input type="text" id="customerName" placeholder="{{ __('Full Name') }}" name="customer_name"
                  value="{{ old('customer_name') }}" required>
              @endauth
              <i class="fas fa-user"></i>
            </div>
            @error('customer_name')
              <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
            @enderror
          </div>

          <div class="input-wrap mb-3">
            <label for="customerPhone">@lang('Phone Number')</label>
            <div class="input-icon-field">
              @auth('web')
                <input type="text" id="customerPhone" placeholder="{{ __('Phone') }}" name="customer_phone"
                  value="{{ old('customer_phone', Auth::guard('web')->user()->mobile) }}" required>
              @else
                <input type="text" id="customerPhone" placeholder="{{ __('Phone') }}" name="customer_phone"
                  value="{{ old('customer_phone') }}" required>
              @endauth
              <i class="fas fa-phone"></i>
            </div>
            @error('customer_phone')
              <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
            @enderror
          </div>

          <div class="input-wrap mb-3">
            <label for="customerEmail">@lang('Email Address')</label>
            <div class="input-icon-field">
              @auth('web')
                <input type="email" id="customerEmail" placeholder="{{ __('Email') }}" name="customer_email"
                  value="{{ old('customer_email', Auth::guard('web')->user()->email) }}" required>
              @else
                <input type="email" id="customerEmail" placeholder="{{ __('Email') }}" name="customer_email"
                  value="{{ old('customer_email') }}" required>
              @endauth
              <i class="fas fa-envelope"></i>
            </div>
            @error('customer_email')
              <p class="mt-1 mb-0 small text-danger">{{ $message }}</p>
            @enderror
          </div>

          <div class="price-option-table mt-3">
            <ul>
              <li class="single-price-option">
                <span>{{ __('Subtotal') }}</span>
                <span class="amount">{{ $general->cur_sym }}<span id="subtotal-amount">0.00</span></span>
              </li>
              <li class="single-price-option">
                <span>{{ __('Discount') }}</span>
                <span class="amount text-success">-{{ $general->cur_sym }}<span id="discount-amount">0.00</span></span>
              </li>
              <li class="single-price-option total-row">
                <span>{{ __('Total') }}</span>
                <span class="amount">{{ $general->cur_sym }}<span id="total-amount">0.00</span></span>
              </li>
            </ul>
          </div>

          <button type="submit" class="btn btn-filled btn-primary btn-form w-100 mt-3">
            <span>{{ __('Request Booking') }}</span>
            <i class="fas fa-arrow-right"></i>
          </button>
        @else
          <a href="{{ route('user.login') }}" class="btn btn-filled btn-primary w-100 mt-2">
            <span>@lang('Login to Book Now')</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        @endif
      </form>
    </div>
  </div>
</div>
