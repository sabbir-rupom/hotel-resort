@extends('frontend.layouts.master')

@section('title')
  @lang($pageTitle) | @lang('Hotel Booking Manager')
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7 col-xl-5">
          <div class="d-flex justify-content-center">
            <div class="verification-code-wrapper">
              <div class="verification-area">

                <form action="{{ route('user.password.verify.code') }}" method="POST" class="submit-form">
                  @csrf
                  <p class="verification-text mb-3">@lang('A 6 digit verification code sent to your email address') : {{ showEmailAddress($email) }}</p>
                  <input type="hidden" name="email" value="{{ $email }}">

                  @include('frontend.user.partials.verification_code')

                  <div class="form-group mb-3">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold p-3 w-100">@lang('Submit')</button>
                  </div>

                  <div class="form-group">
                    @lang('Please check including your Junk/Spam Folder. if not found, you can')
                    <a href="{{ route('user.password.request') }}">@lang('Try to send again')</a>
                  </div>

                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
