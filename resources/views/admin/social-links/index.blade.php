@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-lg-12">
      <div class="card b-radius--10">
        <div class="card-body p-0">
          <div class="table-responsive--md table-responsive">
            <table class="table--light style--two table">
              <thead>
                <tr>
                  <th>@lang('S.N.')</th>
                  <th>@lang('Title')</th>
                  <th>@lang('Icon')</th>
                  <th>@lang('URL')</th>
                  <th>@lang('Serial')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($socialLinks as $k => $socialLink)
                  <tr>
                    <td data-label="@lang('S.N.')">{{ $k + 1 }}</td>
                    <td data-label="@lang('Title')">
                      {{ $socialLink->title }}
                    </td>

                    <td data-label="@lang('Icon')">
                      @if ($socialLink->image)
                        <img src="{{ $socialLink->image_url }}" alt="Icon Image" class="img-fluid rounded-circle"
                          style="max-height: 45px" />
                      @else
                        {!! $socialLink->icon !!}
                      @endif
                    </td>

                    <td data-label="@lang('URL')" class="text-break">
                      {{ $socialLink->url }}
                    </td>

                    <td data-label="@lang('Serial')">
                      {{ $socialLink->serial }}
                    </td>

                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                          data-resource="{{ $socialLink }}" data-modal_title="@lang('Update Social Link')" data-has_status="1"
                          data-url="{{ route('admin.social-links.update', $socialLink) }}" data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.social-links.destroy', $socialLink) }}"
                          data-question="Delete social link?">
                          <i class="la la-times"></i>@lang('Delete')
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                  </tr>
                @endforelse

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- SOCIAL-LINK SAVE METHOD MODAL --}}
  @include('admin.social-links.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Social Link')"
    data-url="{{ route('admin.social-links.store') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection

@push('style-lib')
  <link href="{{ url('build/assets/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
  <script src="{{ url('build/assets/js/fontawesome-iconpicker.js') }}"></script>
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
