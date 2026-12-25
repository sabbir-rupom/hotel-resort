@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <form action="" method="POST">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label>@lang('Sms Send Method')</label>
              <select name="sms_method" class="form-control form-select">
                @php
                    $selected = $general->sms_config->name ?? null;
                @endphp
                <option value="twilio" {{ $selected === 'twilio' || empty($selected) ? 'selected' : '' }}>@lang('Twilio')</option>
                <option value="sslcommerz" {{ $selected === 'sslcommerz' ? 'selected' : '' }}>@lang('Sslcommerz')</option>
                <option value="custom"  {{ $selected === 'custom' ? 'selected' : '' }}>@lang('Custom API')</option>
              </select>
            </div>

            @include('admin.notification.partials.sms-twilio')

            @include('admin.notification.partials.sms-sslcommerz')

            @include('admin.notification.partials.sms-custom')

          </div>
          <div class="card-footer">
            <button type="submit" class="btn w-100 h-45 btn--primary">@lang('Submit')</button>
          </div>
        </form>
      </div><!-- card end -->
    </div>


  </div>


  {{-- TEST MAIL MODAL --}}
  <div id="testSMSModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">@lang('Test SMS Setup')</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
          </button>
        </div>
        <form action="{{ route('admin.setting.notification.sms.test') }}" method="POST">
          @csrf
          <input type="hidden" name="id">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>@lang('Sent to') </label>
                  <input type="text" name="mobile" class="form-control" placeholder="@lang('Mobile')">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
@section('breadcrumb-plugins')
  <button type="button" data-bs-target="#testSMSModal" data-bs-toggle="modal"
    class="btn btn-outline--primary btn-sm"> <i class="las la-paper-plane"></i> @lang('Send Test SMS')</button>
@endsection
@push('style')
  <style>
    .method-select {
      padding: 2px 7px;
    }
  </style>
@endpush
@push('script')
  <script>
    (function($) {
      "use strict";

      var method = $('select[name=sms_method]').val();

      if (!method) {
        method = 'clickatell';
      }

      smsMethod(method);
      $('select[name=sms_method]').on('change', function() {
        var method = $(this).val();
        smsMethod(method);
      });

      function smsMethod(method) {
        $('.configForm').addClass('d-none');
        if (method != 'php') {
          $(`#${method}`).removeClass('d-none');
        }
      }

      $('.addHeader').click(function() {
        var html = `
                    <div class="row mt-3">
                        <div class="col-md-5">
                            <input type="text" name="custom_header_name[]" class="form-control" placeholder="@lang('Headers Name')">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="custom_header_value[]" class="form-control" placeholder="@lang('Headers Value')">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn--danger btn-block removeHeader h-100"><i class="las la-times"></i></button>
                        </div>
                    </div>
                `;
        $('.headerFields').append(html);

      })
      $(document).on('click', '.removeHeader', function() {
        $(this).closest('.row').remove();
      })

      $('.addBody').click(function() {
        var html = `
                    <div class="row mt-3">
                        <div class="col-md-5">
                            <input type="text" name="custom_body_name[]" class="form-control" placeholder="@lang('Body Name')">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="custom_body_value[]" class="form-control" placeholder="@lang('Body Value')">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn--danger btn-block removeBody h-100"><i class="las la-times"></i></button>
                        </div>
                    </div>
                `;
        $('.bodyFields').append(html);

      })
      $(document).on('click', '.removeBody', function() {
        $(this).closest('.row').remove();
      })

      $('select[name=custom_api_method]').val('{{ @$general->sms_config->custom->method }}');

    })(jQuery);
  </script>
@endpush
