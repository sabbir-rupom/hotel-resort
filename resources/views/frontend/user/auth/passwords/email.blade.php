@extends('frontend.layouts.master')

@section('title')
  @lang($pageTitle) | @lang('Hotel Booking Manager')
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row align-items-lg-center justify-content-center">
        <div class="col-lg-6 col-xl-5 col-md-8">
          <div class="form-container">
            <p class="subtitle">@lang('To recover your account please provide your email or username to find your account.')</p>
            <form method="POST" action="{{ route('user.password.email') }}" class="account-form mt-3">
              @csrf
              <div class="form-group mb-3">
                <label>@lang('Username or Email')</label>
                <div class="input-wrap">
                  <input type="text" name="value" value="{{ old('username') }}" class="form--control"
                    placeholder="@lang('Username or email')" required>
                  <i class="fas fa-user"></i>
                </div>
              </div>
              <button type="submit" class="btn btn-primary p-3 w-100">@lang('Submit')</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
