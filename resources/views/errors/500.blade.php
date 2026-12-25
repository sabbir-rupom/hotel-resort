@extends('frontend.layouts.master')

@section('breadcrumb')
  <x-frontend.breadcrumb :breadTitle="__('Server Error')" item1="500" />
@endsection

@section('content')
  <section class="error-section py-5">
    <main class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="{{ Vite::asset('resources/images/500.png') }}" alt="500 Image">
        </div>
        <div class="col-md-6">
          <div class="error-text h-100 d-flex flex-column justify-content-center">
            <h2 class="mb-4">{{ __('Something Went Wrong') }}...</h2>
            <p class="mb-4">{{ __('An unexpected error occurred. Please try again later.') }}</p>
            <div class="text-center">
              <a class="btn btn-primary rounded-pill px-5 py-3" href="{{ url('/') }}">{{ __('Back Home') }}</a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </section>
@endsection
