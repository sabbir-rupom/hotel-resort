@extends('frontend.layouts.master')

@section('content')
  <!-- Banner Section START -->
  <section class="home banner-area">
    @if ($themeVersion === 'slider')
      @includeIf('frontend.home.theme-two.banner-slider')
    @elseif ($themeVersion === 'video')
      @includeIf('frontend.home.theme-two.banner-video')
    @else
      @includeIf('frontend.home.theme-two.banner-static')
    @endif
  </section>
  <!-- Banner Section END -->

  <!-- Booking Form Section START -->
  @if ($home->section_enable_search ?? false)
    @include('frontend.home.theme-two.booking-form')
  @endif
  <!-- Booking Form Section END -->

  <!-- Featured Room Section START -->
  @if ($home->section_enable_featured_room ?? false)
    @include('frontend.home.theme-two.featured-room')
  @endif
  <!-- Featured Room Section END -->

  <!-- Featured Package Section START -->
  @if (($home->section_enable_featured_package ?? false) || ($home->section_enable_featured_service ?? false))
    @include('frontend.home.common.featured-package')
  @endif
  <!-- Featured Package Section END -->

  <!-- FAQ Section START -->
  @include('frontend.home.common.faq')
  <!-- FAQ Section END -->

  <!-- Intro & Counter Section START -->
  @if ($home->section_enable_introduction ?? false)
    @include('frontend.home.theme-two.intro-section')

    @include('frontend.home.theme-two.counter-up-section')
  @endif
  <!-- Intro & Counter Section END -->

  <!-- Video Section START -->
  @if ($home->section_enable_video ?? false)
    @include('frontend.home.common.video-section')
  @endif
  <!-- Video Section END -->


  <!-- Feedback Section START -->
  @if ($home->section_enable_testimonial ?? false)
    @include('frontend.home.theme-two.feedback-section')
  @endif
  <!-- Feedback Section END -->


  <!-- Blog Section START -->
  @include('frontend.home.common.blog-area')
  <!-- Blog Section END -->

  <!-- Brand Section START -->
  @if ($home->section_enable_brand ?? false)
    @include('frontend.home.common.brand-section')
  @endif
  <!-- Brand Section START -->
@endsection

@push('css-vendor')
  <link rel="stylesheet" type="text/css" href="{{ url('build/assets/vendor/slick-slider/slick.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ url('build/assets/vendor/slick-slider/slick-theme.css') }}" />
@endpush
@push('script-vendor')
  <script src="{{ url('build/assets/vendor/slick-slider/slick.min.js') }}"></script>
@endpush

@push('script')
  @vite('resources/frontend/js/home.js')
@endpush
