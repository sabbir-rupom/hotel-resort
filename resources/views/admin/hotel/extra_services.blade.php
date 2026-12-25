@extends('admin.layouts.app')

@section('panel')
  <div class="row">

    <div class="col-lg-12">
      <div class="card b-radius--10">
        <div class="card-body p-0">
          <div class="table-responsive--md table-responsive">
            <table class="table--light table">
              <thead>
                <tr>
                  <th>@lang('S.N.')</th>
                  <th>@lang('Name')</th>
                  <th>@lang('Icon')</th>
                  <th>@lang('Cost')</th>
                  <th>@lang('Status')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($extraServices as $service)
                  <tr>
                    <td data-label="@lang('S.N.')">{{ $extraServices->firstItem() + $loop->index }}</td>

                    <td data-label="@lang('Name')">
                      {{ $service->name }}
                    </td>
                    <td>
                      <img class="img-fluid rounded" style="max-height: 80px" src="{{ getImage($service->image) }}" />
                    </td>

                    <td data-label="@lang('Cost')">
                      {{ showAmount($service->cost) }} {{ __($general->cur_text) }}
                    </td>

                    <td data-label="@lang('Status')">
                      @php echo $service->statusBadge @endphp
                    </td>

                    <td data-label="@lang('Action')">
                      <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn"
                        data-resource="{{ $service }}" data-modal_title="@lang('Update Extra Service')"  data-has_status="1"
                        data-url="{{ route('admin.hotel.extra-services.update', $service->id) }}" data-method="put">
                        <i class="la la-pencil"></i>@lang('Edit')
                      </button>

                      <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                        data-action="{{ route('admin.hotel.extra-services.destroy', $service->id) }}"
                        data-question="Are you sure to delete this service?">
                        <i class="la la-trash"></i>@lang('Delete')
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td class="text-muted text-center" colspan="100%">{{ $emptyMessage }}</td>
                  </tr>
                @endforelse

              </tbody>
            </table><!-- table end -->
          </div>
        </div>
        @if ($extraServices->hasPages())
          <div class="card-footer py-4">
            {{ paginateLinks($extraServices) }}
          </div>
        @endif
      </div><!-- card end -->
    </div>
  </div>

  {{-- Add METHOD MODAL --}}
  <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"></h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
          </button>
        </div>
        <form action="{{ route('admin.hotel.extra-services.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label> @lang('Service Name')</label>
              <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
              <label> @lang('Cost')</label>
              <input type="number" step="0.5" class="form-control" name="cost" value="{{ old('cost') }}"
                required>
            </div>
            <div class="form-group form-image">
              <label>@lang('Image')<sup class="text-danger">*</sup></label>
              <div class="d-flex w-100 justify-content-between mb-2">
                <input type="file" name="image" class="w-75 form-control show-preview me-2"
                  accept=".png, .jpg, .jpeg" />

                <div class="preview-image text-center">
                  <img class="img-fluid rounded" style="max-height: 54px" src="" title="Preview Image" />
                </div>
              </div>
              <small class="fw-bold text--info text-justify">
                @lang('Allowed files: JPG | JPEG | PNG formats. Image icon will be converted to 300X300 automatically')
              </small>
            </div>

            <div class="status"></div>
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

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Extra Service')">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection
