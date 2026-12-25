@extends('admin.layouts.app')

@section('panel')
  <div class="row">
    <div class="col-md-4">
      @include('admin.setting.language.partials.form-translation')
    </div>
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          @isset($langResource[0])
            <table class="table data-table">
              <thead>
                <tr>
                  <th style="max-width: 120px">Language Key</th>
                  <th>Content</th>
                  <th class="text-center" data-orderable="false">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($langResource[0] as $key => $value)
                  <tr>
                    <td>{{ $key }}</td>
                    <td>
                      <textarea class="form-control">{{ $value }}</textarea>
                    </td>
                    <td class="text-center" style="max-width: 50px">
                      <a href="#!" data-url="{{ route('admin.setting.translations.update') }}"
                        class="btn btn-outline--primary btn-save-language" data-key="{{ $key }}"
                        data-lang="{{ $lang->code }}">
                        Update
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endisset
        </div>
      </div>
    </div>
  </div>

@endsection

@push('script')
  <script src="{{ asset('build/assets/js/datatable.init.js') }}"></script>
  <script>
    (function($) {

      $(document).on('click', '.btn-save-language', async function() {
        const $btn = $(this);
        let formData = {
          text_key: $btn.data('key'),
          text_value: $btn.parents('tr').find('textarea').val(),
          lang: $btn.data('lang')
        };

        let url = $btn.data('url');
        $btn.attr('disabled', 'disabled');

        const response = await fetchCall(url, formData, 'POST');

        if (response instanceof Error || !response) {
          iziToast.error({
            message: response?.message || 'Sorry! Ajax request failed',
            position: "topRight"
          });
        } else if (!response.success) {
          iziToast.error({
            message: 'Error! ' + (response.message || 'Update failed'),
            position: "topRight"
          });
        } else {
          iziToast.success({
            message: response.message || 'Updated successfully',
            position: "topRight"
          });
        }

        $btn.removeAttr('disabled');
      });
    })(jQuery);
  </script>
@endpush
