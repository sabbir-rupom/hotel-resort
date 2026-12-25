@extends('frontend.layouts.master')

@section('title')
  @lang('Sign In') | @lang('Hotel Booking Manager')
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row align-items-lg-center justify-content-center justify-content-xl-between">
        <div class="col-lg-6 d-none d-lg-block">
          <img src="{{ getImage('uploads/auth-banner.png') }}" alt="@lang('Image')" class="auth-banner-img img-fluid">
        </div>
        <div class="col-md-8 col-lg-6 col-xl-5">
          <div class="form-container">
            <h3 class="title mb-2">@lang('Sign In Account')</h3>
            <p class="subtitle">@lang('Sign in to manage your bookings, requests, and exclusive guest stays.')</p>
            <form method="POST" action="{{ route('user.login') }}" class="account-form verify-gcaptcha mt-3">
              @csrf
              <div class="form-group mb-3">
                <label>@lang('Username or Email')</label>
                <div class="input-wrap">
                  <input type="text" name="username" value="{{ old('username') }}" placeholder="@lang('Username or email')"
                    required>
                  <i class="fas fa-user"></i>
                </div>
              </div>
              <div class="form-group mb-3">
                <label>@lang('Password')</label>
                <div class="input-wrap">
                  <input type="password" id="password-seen" name="password" placeholder="@lang('Password')" required>
                  <span class="input-lock" title="@lang('Hide password')"><i class="fas fa-eye-slash"></i></span>
                  <span class="input-eye" title="@lang('Show password')"><i class="fas fa-eye"></i></span>
                </div>
              </div>

              <div class="col-md-12">
                <x-captcha :placeholder='true'></x-captcha>
              </div>

              <div class="d-flex justify-content-between align-items-center text-small">
                <div class="form-check d-flex align-items-center me-4">
                  <input class="form-check-input me-2" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                    id="flexCheckDefault">
                  <label class="form-check-label mt-1" for="flexCheckDefault">
                    @lang('Remember Me')
                  </label>
                </div>

                <a href="{{ route('user.password.request') }}" class="text-primary">@lang('Forgot Password?')</a>
              </div>
              <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-primary w-100">@lang('SIGN IN ACCOUNT')</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
