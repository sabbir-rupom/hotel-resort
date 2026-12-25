@extends('frontend.layouts.master')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <img src="{{ Vite::asset('resources/images/oops.png') }}" alt="@lang('Banned')" class="img-fluid mb-4" style="max-width: 280px;">
        <h3 class="text-danger mb-3">@lang('Your Account Has Been Banned')</h3>
        @if (!empty($user->ban_reason))
          <p class="text-muted mb-4"><strong>@lang('Reason'):</strong> {{ $user->ban_reason }}</p>
        @endif
        <a href="{{ route('home') }}" class="btn btn-primary">@lang('Back to Home')</a>
      </div>
    </div>
  </div>
@endsection
