@extends('frontend.layouts.master')

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('Page Not Found') !!}" item1="{!! __('404') !!}" />
@endsection

@section('content')
  <!--    Error section start   -->
  <section class="error-section py-5">
    <main class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="{{ Vite::asset('resources/images/404.png') }}" alt="404 Image">
        </div>
        <div class="col-md-6">
          <div class="error-text h-100 d-flex flex-column justify-content-center">
            <div class="text-center d-none d-md-block mb-1">
              <img src="{{ Vite::asset('resources/images/oops.png') }}" alt="Not Found Image">
            </div>
            <h2 class="mb-4">{{ __('You are not authorized') }}...</h2>
            @isset($exception)
              <p class="mb-4">
                {{ $exception->getMessage() }}
              </p>
            @endisset
            <div class="text-center">
              <a class="btn btn-primary rounded-pill px-5 py-3" href="{{ url('/') }}">{{ __('Back Home') }}</a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </section>
  <!--    Error section end   -->
@endsection
