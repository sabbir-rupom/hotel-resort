@extends('frontend.layouts.master')

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('FAQs') !!}" item1="{!! __('FAQs') !!}" />
@endsection

@section('content')
  <div class="mt-20"></div>

  @includeIf('frontend.home.common.faq')

  <div class="mb-10"></div>
@endsection
