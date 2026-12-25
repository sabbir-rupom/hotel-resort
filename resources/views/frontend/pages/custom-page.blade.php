@extends('frontend.layouts.master')

@section('title')
  {{ $pageContent->title ?? $page->name }}
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb :breadTitle="$pageContent->title ?? $page->name" :item1="$pageContent->title ?? $page->name" />
@endsection

@section('content')
  <section class="pt-20 pb-20">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 ">
          <div class="custom-content">
            @if ($page->image)
              <div class="text-center mb-4">
                <img class="w-100" src="{{ getImage($page->image) }}" style="max-height: 400px" alt="{{ $page->name }}" />
              </div>
            @endif

            {!! sanitizeHtml($pageContent->body ?? '') !!}
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
