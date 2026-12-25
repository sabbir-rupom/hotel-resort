@extends('admin.layouts.app')
@section('panel')
<div class="card">
    <div class="card-body p-4">
      <div class="row">
        @forelse($sliders as $k => $slider)
          <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="card border">
              <img class="card-img-top img-fluid" src="{{ getImage($slider->image) }}" alt="{{ $slider->title }}">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                    data-resource="{{ $slider }}" data-modal_title="@lang('Update Slider')"
                    data-url="{{ route('admin.home-page.sliders.update', $slider) }}" data-image={{ getImage($slider->image) }}
                    data-method="put">
                    <i class="la la-pencil"></i>@lang('Edit')
                  </button>

                  <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                    data-action="{{ route('admin.home-page.sliders.destroy', $slider) }}"
                    data-question="Remove this slider?">
                    <i class="la la-times"></i>@lang('Remove')
                  </button>
                </div>
              </div>
            </div>
          </div>

        @empty
          <div class="col-md-12 text-center">
            {{ __($emptyMessage) }}
          </div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Slider SAVE METHOD MODAL --}}
  @include('admin.frontend.home-page.slider.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Slider')"
    data-url="{{ route('admin.home-page.sliders.store') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection
