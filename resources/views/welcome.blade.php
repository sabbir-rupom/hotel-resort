@extends('frontend.layouts.master')

@section('content')
  <div class="container py-5 text-center">
    <h1>{{ $general->site_name ?? config('app.name') }}</h1>
    <a href="{{ route('home') }}" class="btn btn-primary mt-3">@lang('Go to Home')</a>
  </div>
@endsection
