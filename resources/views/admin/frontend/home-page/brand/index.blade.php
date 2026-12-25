@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <div class="row">
        @forelse($brands as $k => $brand)
          <div class="col-lg-2 col-md-4 col-sm-6">
            @php
              $brandImage = getImage(getFilePath('brand') . '/' . $brand->image);
            @endphp
            <div class="card border">
              <img class="card-img-top img-fluid" src="{{ $brandImage }}" alt="{{ $brand->name }}">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                    data-resource="{{ $brand }}" data-modal_title="@lang('Update Brand')"
                    data-url="{{ route('admin.home-page.brands.update', $brand) }}" data-image={{ $brandImage }}
                    data-method="put">
                    <i class="la la-pencil"></i>@lang('Edit')
                  </button>

                  <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                    data-action="{{ route('admin.home-page.brands.destroy', $brand) }}"
                    data-question="Remove this brand?">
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

  {{-- BRAND SAVE METHOD MODAL --}}
  @include('admin.frontend.home-page.brand.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Brand')"
    data-url="{{ route('admin.home-page.brands.store') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection
