@extends('frontend.layouts.master')

@section('title')
  @lang('Rooms & Suites')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb :breadTitle="__('Rooms & Suites')" :item1="__('Rooms')" />
@endsection

@section('content')
  <section class="room-list-view section-padding section-bg">
    <div class="container a-container">
      <div class="row g-4 g-xl-5 align-items-start">
        <article class="col-lg-8">
          @include('frontend.rooms.partials.room-list')
        </article>
        <aside class="col-lg-4">
          @include('frontend.rooms.partials.room-filter')
        </aside>
      </div>
    </div>
  </section>
@endsection

@push('script')
  @vite(['resources/frontend/js/range-slider.js'])
@endpush
