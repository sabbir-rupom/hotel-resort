@extends('frontend.layouts.master')

@section('title')
  {!! __('Cookie Policy') !!}
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __('Cookie Policy') !!}" item1="{!! __('Cookie Policy') !!}" />
@endsection

@section('content')
  <section class="pt-20 pb-20">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 ">
          <div class="custom-content">
            {!! sanitizeHtml($general->cookie_description ?? 'Cookie') !!}

            <div class="d-flex justify-content-center mt-4">
              @if (getCookie('gdpr_cookie'))
                <a href="javascript:void(0)" disabled="disabled" aria-disabled="true" style="cursor: not-allowed;"
                  class="btn btn-lg btn-primary rounded-pill px-5 py-3">@lang('Cookie Accepted')</a>
              @else
                <a href="{{ route('cookie.accept') }}"
                  class="btn btn-lg btn-primary rounded-pill px-5 py-3">@lang('Accept All Cookie')</a>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
