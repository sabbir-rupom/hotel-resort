@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <div class="card-header">
          <h4 class="mt-2 card-title">@lang('Update Testimonial Section')</h4>
        </div>
        <div class="card-body">
          @include('admin.frontend.home-page.testimonial.partials.form')
        </div>
      </div>
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between">
            <h4 class="mt-2 card-title">Testimonials</h4>
            <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Testimonial')"
              data-url="{{ route('admin.home-page.testimonials.store') }}">
              <i class="las la-plus"></i>@lang('Add New ')
            </button>
          </div>
          <div class="card-body">
            @include('admin.frontend.home-page.testimonial.partials.list')

            @include('admin.frontend.home-page.testimonial.partials.modal')
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('style-lib')
  <link href="{{ url('build/assets/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
  <script src="{{ asset('build/assets/js/fontawesome-iconpicker.js') }}"></script>
@endpush

@push('script')
  <script>
    (function($) {
      "use strict";

      $('.iconPicker').iconpicker().on('iconpickerSelected', function(e) {
        $('.iconPicker').val(`<i class="${e.iconpickerValue}"></i>`);
      });

    })(jQuery);
  </script>
@endpush
