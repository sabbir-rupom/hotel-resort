@extends('frontend.layouts.master')

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('Session Expired') !!}" item1="{!! __('419') !!}" />
@endsection

@section('content')
  <!--    Error section start   -->
  <section class="error-section py-5">
    <main class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="{{ Vite::asset('resources/images/419.png') }}" alt="419 Image">
        </div>
        <div class="col-md-6">
          <div class="error-text h-100 d-flex flex-column justify-content-center">
            <div class="text-center d-none d-md-block mb-1">
              <img src="{{ Vite::asset('resources/images/oops.png') }}" alt="Not Found Image">
            </div>
            <h2 class="mb-4">{{ __('Your Session Has Expired') }}...</h2>
            <div class="text-center">
              <a class="btn btn-primary rounded-pill px-5 py-3" href="{{ route('user.login') }}">{{ __('Login Now') }}</a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </section>
  <!--    Error section end   -->
@endsection
