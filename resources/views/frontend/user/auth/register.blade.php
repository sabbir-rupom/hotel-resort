@extends('frontend.layouts.master')

@section('title')
  @lang('Sign Up') | @lang('Hotel Booking Manager')
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10 col-lg-7">
          <div class="form-container">
            <h3 class="title mb-2">{{ __('Sign Up Account') }}</h3>
            <p class="subtitle">
              @lang('Create your guest account for effortless reservations and personalized resort stays.')
            </p>
            <form class="account-form verify-gcaptcha mt-3" action="{{ route('user.register') }}" method="POST">
              @csrf
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group mb-3">
                    <label>@lang('Username')</label>
                    <div class="input-wrap">
                      <input type="text" name="username" class="checkUser" placeholder="@lang('Username')"
                        value="{{ old('username') }}" required data-url="{{ route('user.checkUser') }}">
                      <i class="fas fa-user"></i>
                      <small class="text-danger usernameExist"></small>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="form-group mb-3">
                    <label>@lang('Email')</label>
                    <div class="input-wrap">
                      <input type="email" name="email" class="form--control checkUser" value="{{ old('email') }}"
                        placeholder="@lang('Email Address')" required data-url="{{ route('user.checkUser') }}">
                      <i class="fas fa-user"></i>
                      <small class="text-danger emailExist"></small>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="form-group mb-3">
                    <div class="secure-password-popup">
                      <label>@lang('Password')</label>
                      <div class="input-wrap hover-input-popup">
                        <input type="password" class="form--control" id="password-seen" name="password"
                          placeholder="@lang('Password')" required>
                        <span class="input-lock" title="@lang('Hide password')"><i class="fas fa-eye-slash"></i></span>
                        <span class="input-eye" title="@lang('Show password')"><i class="fas fa-eye"></i></span>
                      </div>
                      @if ($general->secure_password)
                        <div class="input-popup">
                          <p class="error lower">@lang('1 small letter minimum')</p>
                          <p class="error capital">@lang('1 capital letter minimum')</p>
                          <p class="error number">@lang('1 number minimum')</p>
                          <p class="error special">@lang('1 special character minimum')</p>
                          <p class="error minimum">@lang('6 character password')</p>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="form-group mb-3">

                    <label>@lang('Confirm Password')</label>
                    <div class="input-wrap">
                      <input type="password" class="form--control" name="password_confirmation"
                        placeholder="@lang('Confirm Password')" required>
                      <i class="fas fa-lock"></i>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="form-group">
                    <label>@lang('Country')</label>
                    <div class="input-wrap">
                      <select name="country" class="nice-select">
                        @foreach ($countries as $key => $country)
                          <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}"
                            data-code="{{ $key }}">
                            {{ __($country->country) }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>


                <div class="col-sm-6 input-wrap">
                  <div class="form-group mb-3">

                    <label>@lang('Mobile')</label>
                    <div class="input-group">
                      <span class="input-group-text mobile-code" id="basic-addon1"></span>
                      <input type="hidden" name="mobile_code">
                      <input type="hidden" name="country_code">
                      <input type="number" class="form-control checkUser" name="mobile"
                        placeholder="{{ __('Phone') }}" aria-describedby="basic-addon1" data-url="{{ route('user.checkUser') }}">
                    </div>
                    <small class="text-danger mobileExist"></small>
                  </div>
                </div>

                <div class="col-md-12">
                  <x-captcha :placeholder='true'></x-captcha>
                </div>

                @if (isTrue($general->agree ?? false))
                  <div class="col-md-12">
                    <div class="form-group">
                      <div class="form-check custom--checkbox">
                        <input class="form-check-input" type="checkbox" id="agree" @checked(old('agree'))
                          name="agree">
                        <label class="form-check-label" for="agree">
                          @lang('I agree with')
                          <a class="text-primary" href="{{ url('privacy-policy') }}">@lang('Privacy Policy'),</a>
                          <a class="text-primary" href="{{ url('terms') }}">@lang('Terms of Service'),</a>
                          <a class="text-primary" href="{{ url('refund-policy') }}">@lang('Refund and Cancellation Policy'),</a>
                        </label>
                      </div>
                    </div>
                  </div>
                @endif

                <div class="col-lg-12 mt-3">
                  <button type="submit" class="btn btn-primary w-100">@lang('CREATE AN ACCOUNT')</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('script')
  <script>
    "use strict";
    window.mobileCode = @json($mobileCode ?? '');
    window.securePasswordNeeded = {{ ($general->secure_password ?? false) ? 'true' : 'false' }};
  </script>
  @vite(['resources/frontend/js/auth.js'])
@endpush
