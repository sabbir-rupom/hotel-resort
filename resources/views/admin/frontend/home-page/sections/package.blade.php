@extends('admin.layouts.app')
@section('panel')
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <h4 class="mt-2 card-title">@lang('Update Package Section')</h4>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.home-page.section.package') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
              <label>@lang('Package Section Title')</label>
              <input type="text" class="form-control" name="package_section_title"
                value="{{ homeSetting('package_section_title') }}" required />
            </div>

            <div class="form-group mb-3">
              <label>@lang('Package Section Subtitle')</label>
              <input type="text" class="form-control" name="package_section_subtitle"
                value="{{ homeSetting('package_section_subtitle') }}" required />
            </div>

            <button type="submit" class="btn btn--primary w-100 h-45 mt-2">@lang('Update')</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mt-2 card-title">@lang('Package Items')</h4>
          <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Package Item')"
            data-url="{{ route('admin.home-page.packages.store') }}">
            <i class="las la-plus"></i>@lang('Add New')
          </button>
        </div>
        <div class="card-body">
          <div class="table-responsive--md table-responsive">
            <table class="table--light style--two table">
              <thead>
                <tr>
                  <th>@lang('Serial')</th>
                  <th>@lang('Icon / Image')</th>
                  <th>@lang('Title & Description')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($packages as $package)
                  <tr>
                    <td data-label="@lang('Serial')">
                      <span class="badge badge--primary">{{ $package->serial }}</span>
                    </td>
                    <td data-label="@lang('Icon / Image')">
                      @if ($package->image)
                        <img src="{{ getImage($package->image) }}" alt="{{ $package->title }}"
                          class="img-fluid rounded" style="max-height: 48px; max-width: 68px; object-fit: cover;" />
                      @else
                        <span class="fs-4 text--primary">{!! sanitizeHtml($package->icon) !!}</span>
                      @endif
                    </td>
                    <td data-label="@lang('Title & Description')">
                      <div class="fw-bold">{{ $package->title }}</div>
                      <small class="text-muted">{{ fewWords(strip_tags((string) $package->description), 80) }}</small>
                    </td>
                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                          data-resource="{{ json_encode($package) }}" data-modal_title="@lang('Update Package Item')"
                          data-url="{{ route('admin.home-page.packages.update', $package) }}" data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.home-page.packages.destroy', $package) }}"
                          data-question="@lang('Delete this package item?')">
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

  {{-- Create / Update Modal --}}
  <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">@lang('Add Package Item')</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
          </button>
        </div>
        <form action="{{ route('admin.home-page.packages.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>@lang('Serial No.')</label>
                  <input type="number" min="0" class="form-control" name="serial" value="{{ old('serial', 1) }}" required>
                </div>
              </div>
              <div class="col-md-8">
                <div class="form-group">
                  <label>@lang('Title')</label>
                  <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>@lang('Short Description')</label>
              <textarea class="form-control" name="description" rows="3" required>{{ old('description') }}</textarea>
            </div>

            <div class="switch-icon-form">
              <div class="form-group form-icon">
                <label>@lang('Icon')</label>
                <div class="input-group">
                  <input type="text" class="form-control iconPicker icon" autocomplete="off" name="icon">
                  <span class="input-group-text input-group-addon" data-icon="fas fa-suitcase-rolling" role="iconpicker"></span>
                </div>
              </div>
              <div class="form-group form-image">
                <label>@lang('or, Image')</label>
                <div class="d-flex w-100 justify-content-between align-items-center">
                  <input type="file" name="image" class="mw-50 form-control show-preview me-2"
                    accept=".png, .jpg, .jpeg, .webp" />

                  <div class="preview-image text-center">
                    <img class="img-fluid rounded" style="max-height: 54px" src="" title="Preview Image" />
                  </div>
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

  <x-confirmation-modal></x-confirmation-modal>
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
