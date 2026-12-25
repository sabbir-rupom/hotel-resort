@extends('frontend.layouts.master')

@section('title')
  @lang('404 - Page Not Found')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __('Page Not Found') }}" item1="{{ __('404') }}" />
@endsection

@section('content')
  <section class="error-section section-padding section-bg">
    <div class="container a-container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
          <div class="error-card text-center">
            <div class="error-visual" aria-hidden="true">
              <span class="error-code">404</span>
              <div class="error-badge-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10" />
                  <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
                </svg>
              </div>
            </div>

            <span class="error-eyebrow">@lang('Error 404 · Page Not Found')</span>

            <h2 class="error-title">{{ __('This Path Leads Off the Map') }}</h2>

            @php
              $errorMessage = isset($exception) && trim((string) $exception->getMessage()) !== ''
                  ? $exception->getMessage()
                  : __('The page you are looking for may have been moved, renamed, or is temporarily unavailable.');
            @endphp
            <p class="error-message">{{ $errorMessage }}</p>

            <div class="error-actions">
              <a class="btn btn-primary btn-filled" href="{{ route('home') }}">
                <i class="fas fa-home"></i>
                <span>@lang('Back to Home')</span>
              </a>
              <a class="btn btn-error-secondary" href="{{ route('room.index') }}">
                <span>@lang('Explore Rooms & Suites')</span>
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>

            <div class="error-quick-links">
              <a href="{{ url('/gallery') }}">@lang('Gallery')</a>
              <span class="dot" aria-hidden="true">•</span>
              <a href="{{ route('blog.index') }}">@lang('Resort Journal')</a>
              <span class="dot" aria-hidden="true">•</span>
              <a href="{{ url('/contact') }}">@lang('Contact Concierge')</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
