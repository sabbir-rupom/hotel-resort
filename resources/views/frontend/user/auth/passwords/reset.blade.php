@extends('frontend.layouts.master')

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row align-items-lg-center justify-content-center">
        <div class="col-lg-6 col-xl-5 col-md-8">
          <div class="form-container">
            <p class="subtitle">@lang('Your account is verified successfully. Now you can change your password. Please enter a strong password and don\'t share it with anyone.')</p>
            <form method="POST" action="{{ route('user.password.update') }}" class="account-form mt-3">
              @csrf
              <input type="hidden" name="email" value="{{ $email }}">
              <input type="hidden" name="token" value="{{ $token }}">
              <div class="form-group mb-3">
                <div class="secure-password-popup">
                  <label>@lang('Password')</label>
                  <div class="input-wrap">
                    <input type="password" id="password-seen" name="password" placeholder="@lang('Password')" required>
                    <span class="input-lock"><i class="fas fa-lock"></i></span>
                    <span class="input-eye"><i class="la la-eye"></i></span>
                  </div>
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

              <div class="form-group mb-3">
                <label>@lang('Confirm Password')</label>
                <div class="input-wrap">
                  <input type="password" class="form--control" name="password_confirmation"
                    placeholder="@lang('Confirm Password')" required>
                  <i class="fas fa-lock"></i>
                </div>
              </div>
              <div class="col-lg-12 mt-1">
                <button type="submit" class="btn btn-primary p-3 w-100">@lang('Submit')</button>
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
    window.securePasswordNeeded = {{ ($general->secure_password ?? false) ? 'true' : 'false' }};
  </script>
  @vite(['resources/frontend/js/auth.js'])
@endpush
