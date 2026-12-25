@extends('frontend.layouts.user-panel')

@section('title')
  @lang('Change Password')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('Change Password') !!}" item0="{!! __('User') !!}"
    item1="{!! __('Profile') !!}" />
@endsection

@section('panel')
  <div class="card custom--card">
    <div class="card-header">
      <h5 class="card-title">@lang('Password Change')</h5>
    </div>

    <div class="card-body">
      <form action="" method="post">
        @csrf
        <div class="form-group mb-3">
          <label>@lang('Current Password')</label>
          <div class="input-wrap">
            <input type="password" class="form--control" name="current_password" placeholder="@lang('Current Password')" required
              autocomplete="current-password">
            <i class="la la-lock-open"></i>
          </div>
        </div>

        <div class="form-group mb-3">
          <label>@lang('New Password')</label>
          <div class="secure-password-popup">
            <div class="input-wrap">
              <input type="password" class="form--control" name="password" placeholder="@lang('New Password')" required
                autocomplete="current-password">
              <i class="las la-lock"></i>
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

        <div class="form-group">
          <label>@lang('Confirm Password')</label>
          <div class="input-wrap">
            <input type="password" class="form--control" name="password_confirmation" placeholder="@lang('Confirm Password')"
              required>
            <i class="las la-lock"></i>
          </div>
        </div>

        <button type="submit" class="btn btn-lg fs-5 mt-4 mb-2 w-100 btn-primary">@lang('Submit Changes')</button>
      </form>
    </div>
  </div>
@endsection

@push('script')
  <script>
    "use strict";
    window.securePasswordNeeded = {{ ($general->secure_password ?? false) ? 'true' : 'false' }};
  </script>
  @vite(['resources/frontend/js/auth.js'])
@endpush
