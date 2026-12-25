@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-none-30">
    <div class="col-lg-12 col-md-12 mb-30">
      <div class="card">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
              <form action="" method="POST">
                @csrf
                <div class="form-group mb-3">
                  <label>@lang('Site Base Color')</label>
                  <div class="input-group">
                    <span class="input-group-text border-0 p-0">
                      <input type='text' class="form-control colorPicker"
                        value="{{ $general->color_base ?? '2E6F5E' }}" />
                    </span>
                    <input type="text" class="form-control colorCode" name="color_base" required
                      value="{{ $general->color_base ?? '2E6F5E' }}" />
                  </div>
                </div>

                <div class="form-group">
                  <label>@lang('Secondary Color')</label>
                  <div class="input-group">
                    <span class="input-group-text border-0 p-0">
                      <input type='text' class="form-control colorPicker"
                        value="{{ $general->color_secondary ?? '222222' }}" />
                    </span>
                    <input type="text" class="form-control colorCode" name="color_secondary" required
                      value="{{ $general->color_secondary ?? '222222' }}" />
                  </div>
                </div>

                <div class="form-group">
                  <label>@lang('Breadcrumb Section Overlay Color')</label>
                  <div class="input-group">
                    <span class="input-group-text border-0 p-0">
                      <input type='text' class="form-control colorPicker"
                        value="{{ $general->color_breadcrumb_overlay ?? 'FDE5E6' }}" />
                    </span>
                    <input type="text" class="form-control colorCode" name="color_breadcrumb_overlay" required
                      value="{{ $general->color_breadcrumb_overlay ?? 'FDE5E6' }}" />
                  </div>
                </div>

                <div class="form-group">
                  <label>@lang('Breadcrumb Section Overlay Opacity')</label>
                  <input type="number" class="form-control" name="color_breadcrumb_overlay_opacity" step="any" max="1" min="0" required
                    value="{{ $general->color_breadcrumb_overlay_opacity ?? 0.75 }}" />
                </div>

                <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection


@push('script-lib')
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

      $('.select2-basic').select2({
        dropdownParent: $('.card-body')
      });
    })(jQuery);
  </script>
@endpush
