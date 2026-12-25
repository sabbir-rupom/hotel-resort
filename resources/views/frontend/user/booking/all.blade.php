@extends('frontend.layouts.user-panel')

@section('title')
  @lang('Booking History')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('Booking History') !!}" item0="{!! __('User') !!}"
    item1="{!! __('All Bookings') !!}" />
@endsection

@section('panel')
  @include('partials.user.booking-history-table', $bookings)
@endsection
