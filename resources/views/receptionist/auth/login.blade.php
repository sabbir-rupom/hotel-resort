@extends('receptionist.layouts.master')
@section('content')
  <div class="login-main" style="background-image: url('{{ Vite::asset('resources/images/login.jpg') }}');">
    <div class="container custom-container">
      <div class="row justify-content-center">
        <div class="col-xxl-5 col-xl-5 col-lg-6 col-md-8 col-sm-11">
          <div class="login-area">
            <div class="login-wrapper">
              <div class="login-wrapper__top">
                <h3 class="title text-white">
                  @lang('Welcome to') <br>
                  <strong>{{ __($general->site_name ?? 'Website') }}</strong>
                </h3>
                <p class="text-white mt-2">{{ __($pageTitle) }} @lang('to') @lang('Dashboard')</p>
              </div>
              <div class="login-wrapper__body">
                <form action="{{ route('receptionist.login') }}" method="POST"
                  class="cmn-form mt-30 verify-gcaptcha login-form">
                  @csrf
                  <div class="form-group">
                    <label>@lang('Username')</label>
                    <input type="text" class="form-control" name="username" value="{{ old('username') }}" required>
                  </div>
                  <div class="form-group">
                    <label>@lang('Password')</label>
                    <input type="password" class="form-control" name="password" required>
                  </div>
                  <x-captcha></x-captcha>
                  <div class="d-flex flex-wrap justify-content-between">
                    <div class="form-check me-3">
                      <input class="form-check-input" name="remember" type="checkbox" id="remember">
                      <label class="form-check-label" for="remember">@lang('Remember Me')</label>
                    </div>
                    <a href="{{ route('receptionist.password.reset') }}" class="forget-text">@lang('Forgot Password?')</a>
                  </div>
                  <button type="submit" class="btn cmn-btn w-100">@lang('LOGIN')</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
