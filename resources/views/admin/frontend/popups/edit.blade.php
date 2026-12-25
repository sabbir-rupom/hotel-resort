@extends('admin.layouts.app')
@section('panel')
  <div class="popup-form-container">
    <div class="row">
        <div class="col-lg-6 offset-lg-1 card">

        <div class="card-body py-4 px-3">
          <form action="{{ route('admin.popups.update', $popup) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')

            <input type="hidden" name="type" value="{{ $popup->type }}">

            @include('admin.frontend.popups.partials.form', [
                'type' => $popup->type,
                'popup' => $popup,
            ])

            <button type="submit" class="btn btn-lg btn--primary w-100 p-3">@lang('Update')</button>

          </form>
        </div>

      </div>
    </div>
  </div>
@endsection

@section('breadcrumb-plugins')
  <a href="{{ route('admin.popups.index') }}" class="btn btn-sm btn-outline--primary">
    <i class="far fa-angle-double-left"></i>@lang('Back')
  </a>
@endsection

@push('script-lib')
  <script src="{{ asset('build/assets/js/datepicker.min.js') }}"></script>
  <script src="{{ asset('build/assets/js/datepicker.en.js') }}"></script>
  <script src="{{ asset('build/assets/js/spectrum.min.js') }}"></script>
@endpush

@push('style-lib')
  <link rel="stylesheet" href="{{ asset('build/assets/css/spectrum.min.css') }}">
@endpush


@push('script')
  <script>
    (function($) {
      "use strict";
      $('.colorPicker').spectrum({
        color: $(this).data('color'),
        change: function(color) {
          $(this).parent().siblings('.colorCode').val(color.toHexString().replace(/^#?/, ''));
        }
      });

      $('.colorCode').on('input', function() {
        var clr = $(this).val();
        $(this).parents('.input-group').find('.colorPicker').spectrum({
          color: clr,
        });
      });

      let dateValue = $('.datepicker-here').data('default');
      let datepicker = $('.datepicker-here').datepicker({
        minDate: new Date(),
        dateFormat: 'dd-mm-yy',
        language: "en",
      });

      if (dateValue) {
        setTimeout(() => {
            $('.datepicker-here').val(dateValue);
        }, 100);
      }
    })(jQuery);
  </script>
@endpush
