@extends('frontend.layouts.master')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 text-center">
        <div class="card">
          <div class="card-body py-5">
            <h5 class="mb-3">@lang('Redirecting to Secure Stripe Checkout')</h5>
            <p class="text-muted">@lang('Please wait while we transfer you to Stripe to complete your payment securely.')</p>
            @if (!empty($data->redirect_url))
              <a href="{{ $data->redirect_url }}" class="btn btn-primary mt-3">@lang('Continue to Stripe')</a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
