@extends('admin.layouts.master')
@section('content')
  <div class="login-main"
    style="background-image: url('{{ Vite::asset('resources/images/login.jpg') }}'); background-size: cover;">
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
                <form action="{{ route('admin.login') }}" method="POST"
                  class="cmn-form mt-30 verify-gcaptcha login-form">
                  @csrf
                  <div class="form-group">
                    <label for="username">@lang('Username or Email')</label>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username"
                      value="{{ old('username') }}" placeholder="@lang('Enter username or email')" required>
                    @error('username')
                      <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                    @enderror
                  </div>
                  <div class="form-group">
                    <label>@lang('Password')</label>
                    <input type="password" class="form-control" name="password" required id="userpassword">
                  </div>
                  <x-captcha></x-captcha>
                  <div class="d-flex flex-wrap justify-content-between">
                    <div class="form-check me-3">
                      <input class="form-check-input" name="remember" type="checkbox" id="remember">
                      <label class="form-check-label" for="remember">@lang('Remember Me')</label>
                    </div>
                    <a href="{{ route('admin.password.reset') }}" class="forget-text">@lang('Forgot Password?')</a>
                  </div>
                  <button type="submit" class="btn cmn-btn w-100">@lang('LOGIN')</button>
                </form>

                @if (config('app.demo'))
                  <form action="{{ route('admin.demo.login') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-dark w-100 p-3">
                      <i class="las la-user-shield me-1"></i>@lang('ADMIN LOGIN')
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('script')
  <script>
    function loginUser(user, password) {
      $('input#username').val(user);
      $('input#userpassword').val(password);
    }
  </script>
@endpush
