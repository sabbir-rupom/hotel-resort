@extends('frontend.layouts.master')

@section('title')
  @lang('Gallery')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __('Gallery') }}" item1="{{ __('Gallery') }}" />
@endsection

@section('content')
  <section class="gallery-wrap section-padding section-bg">
    <div class="container a-container">
      @if ($images->count() > 0)
        <!-- Render Gallery Category Filter Sequence -->
        <div class="gallery-filter">
          <ul class="gallery-filter-nav">
            <li class="active" data-filter="*">@lang('Show All')</li>

            @foreach ($galleries as $id => $name)
              <li data-filter=".item-{{ $id }}">{{ __($name) }}</li>
            @endforeach
          </ul>
        </div>
        <!-- Render End -->

        <!-- Render Gallery Image List -->
        <div class="row g-4 gallery-filter-items justify-content-center">
          @foreach ($images as $image)
            @php
              $imageUrl = getImage(rtrim(getFilePath('galleryImage'), '/') . '/' . $image->image);
            @endphp
            <div class="col-lg-4 col-md-6 gallery-item-box item-{{ $image->gallery_id }}">
              <a class="gallery-item d-block" href="{{ $imageUrl }}" style="background-image: url('{{ $imageUrl }}');">
                <div class="gallery-content">
                  <h3>{{ __($image->caption) }}</h3>
                  <span class="gallery-zoom-badge" aria-hidden="true"><i class="fas fa-expand-alt"></i></span>
                </div>
              </a>
            </div>
          @endforeach
        </div>
        <!-- Render End -->
      @else
        <x-frontend.empty-state
          icon="fas fa-images"
          :title="__('No Gallery Photos Found')"
          :message="__('Check back soon for new resort photography.')"
        />
      @endif
    </div>
  </section>
@endsection
