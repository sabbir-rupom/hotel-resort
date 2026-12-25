@extends('frontend.layouts.master')

@section('title')
  {{ __($roomType->name) }} | @lang('Rooms & Suites')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __($roomType->name) }}" item1="{{ __('Rooms') }}"
    item1_url="{{ route('room.index') }}" item2="{{ __($roomType->name) }}" />
@endsection

@section('content')
  <section class="room-list-view room-detail-page section-padding section-bg">
    <div class="container a-container">
      <div class="row g-4 g-xl-5 align-items-start">
        <article class="col-lg-8">
          {{-- show error message for invalid booking request --}}
          @includeIf('frontend.rooms.partials.error-bookings')

          @include('frontend.rooms.partials.room-detail')
        </article>
        <aside class="col-lg-4">
          @include('frontend.rooms.partials.booking-form')
        </aside>
      </div>
    </div>
  </section>
@endsection

@push('css-vendor')
  <link rel="stylesheet" type="text/css" href="{{ url('build/assets/vendor/slick-slider/slick.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ url('build/assets/vendor/slick-slider/slick-theme.css') }}" />
@endpush
@push('script-vendor')
  <script src="{{ url('build/assets/vendor/slick-slider/slick.min.js') }}"></script>
@endpush

@push('script')
  @vite('resources/frontend/js/hotel-room.js')
  @vite('resources/frontend/js/payment.js')
@endpush
