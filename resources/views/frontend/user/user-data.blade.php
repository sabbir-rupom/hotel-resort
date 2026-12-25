@extends('frontend.layouts.master')

@section('title')
  @lang('User Data')
@endsection

@section('content')
  <section class="auth-section">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-7">
        <div class="form-container">
          <h3 class="title text-center mb-2">{{ __('Please Fill-up Your Information') }}</h3>
          <hr class="border-primary">
          <form method="POST" action="{{ route('user.data.submit') }}">
            @csrf
            <div class="row mt-4">
              <div class="form-group col-sm-6 mb-3 mb-3">
                <label class="form-label">@lang('First Name')</label>
                <input type="text" class="form--control" name="firstname" value="{{ old('firstname') }}" required>
              </div>

              <div class="form-group col-sm-6 mb-3 mb-3">
                <label class="form-label">@lang('Last Name')</label>
                <input type="text" class="form--control" name="lastname" value="{{ old('lastname') }}" required>
              </div>
              <div class="form-group col-sm-6 mb-3">
                <label class="form-label">@lang('Address')</label>
                <input type="text" class="form-control form--control" name="address" value="{{ old('address') }}">
              </div>
              <div class="form-group col-sm-6 mb-3">
                <label class="form-label">@lang('State')</label>
                <input type="text" class="form-control form--control" name="state" value="{{ old('state') }}">
              </div>
              <div class="form-group col-sm-6 mb-3">
                <label class="form-label">@lang('Zip Code')</label>
                <input type="text" class="form-control form--control" name="zip" value="{{ old('zip') }}">
              </div>

              <div class="form-group col-sm-6 mb-3">
                <label class="form-label">@lang('City')</label>
                <input type="text" class="form-control form--control" name="city" value="{{ old('city') }}">
              </div>
            </div>
            <div class="form-group mt-3">
              <button type="submit" class="btn btn-primary w-100 py-3 fs-5">
                @lang('Submit')
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
