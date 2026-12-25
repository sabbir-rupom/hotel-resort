@extends('frontend.layouts.master')

@section('content')
  <div class="container">
    <div class="d-flex justify-content-center">
      <div class="verification-code-wrapper">
        <div class="verification-area">
          <h5 class="pb-2 mb-3 text-center border-bottom">@lang('Verify Mobile Number')</h5>
          <form action="{{ route('user.verify.mobile') }}" method="POST" class="submit-form">
            @csrf
            <p class="verification-text mb-3">@lang('A 6 digit verification code sent to your mobile number') : +{{ showMobileNumber(auth()->user()->mobile) }}</p>
            @include('frontend.user.partials.verification_code')
            <div class="mb-3">
              <button type="submit" class="btn btn-primary p-2 fs-5 w-100">@lang('Submit')</button>
            </div>
            <div class="form-group">
              <p>
                @lang('If you don\'t get any code'), <a href="{{ route('user.send.verify.code', 'phone') }}" class="forget-pass">
                  @lang('Try again')</a>
              </p>
              @if ($errors->has('resend'))
                <small class="text-danger mt-3">{{ $errors->first('resend') }}</small>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
