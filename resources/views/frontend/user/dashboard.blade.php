@extends('frontend.layouts.user-panel')

@section('title')
  @lang('Dashboard')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb :breadTitle="__('Dashboard')" :item0="__('User')" :item1="__('Home')" />
@endsection

@section('panel')
  <h5 class="text--secondary mb-3">@lang('Booking Overview')</h5>
  <div class="row gy-4 pb-3">
    <x-frontend.stat-widget :title="__('Total')" :amount="$booking['total']" icon="las la-clipboard-list" variant="base" />
    <x-frontend.stat-widget :title="__('Requested')" :amount="$booking['request']" icon="las la-book" variant="primary" />
    <x-frontend.stat-widget :title="__('Active')" :amount="$booking['successful']" icon="las la-check" variant="success" />
    <x-frontend.stat-widget :title="__('Cancelled')" :amount="$booking['cancelled']" icon="las la-times" variant="danger" />
    <x-frontend.stat-widget :title="__('Checked Out')" :amount="$booking['checkedOut']" icon="las la-list-alt" variant="dark" />
    <x-frontend.stat-widget :title="__('Payment')" :amount="$general->cur_sym . showAmount($booking['total_payment'])" icon="la la-money" variant="dark" />
  </div>

  <h5 class="text--secondary my-3">@lang('Recent Bookings')</h5>
  @include('partials.user.booking-history-table', $bookings)
@endsection
