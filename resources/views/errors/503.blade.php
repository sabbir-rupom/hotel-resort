@extends('frontend.layouts.master')

@section('breadcrumb')
  <x-frontend.breadcrumb :breadTitle="__('Service Unavailable')" item1="503" />
@endsection

@section('content')
  <section class="error-section py-5">
    <main class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="{{ Vite::asset('resources/images/500.png') }}" alt="503 Image">
        </div>
        <div class="col-md-6">
          <div class="error-text h-100 d-flex flex-column justify-content-center">
            <h2 class="mb-4">{{ __('Service Temporarily Unavailable') }}...</h2>
            <p class="mb-4">{{ __('Please check back shortly.') }}</p>
            <div class="text-center">
              <a class="btn btn-primary rounded-pill px-5 py-3" href="{{ url('/') }}">{{ __('Back Home') }}</a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </section>
@endsection
