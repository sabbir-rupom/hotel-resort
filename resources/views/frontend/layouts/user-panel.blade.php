@extends('frontend.layouts.master')

@section('content')
  <section class="container section-padding client-page-section px-4 px-lg-0">
    <div class="row">
      <div class="col-lg-3">
        @include('frontend.user.partials.sidenav')
      </div>
      <div class="col-lg-9">
        <div class="user-sidebar-toggler-wrapper d-inline-block text-end d-xl-none">
          <span class="user-sidebar-toggler"><i class="fas fa-sliders-h"></i></span>
        </div>
        @yield('panel')
      </div>
    </div>
  </section>
@endsection
