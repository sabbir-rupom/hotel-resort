@extends('admin.layouts.app')
@section('panel')
  <div class="card b-radius--10">
    <div class="card-body p-0">
      <div class="table-responsive--md table-responsive">
        <table class="table--light style--two table">
          <thead>
            <tr>
              <th>@lang('S.N.')</th>
              <th>@lang('Image')</th>
              <th>@lang('Name')</th>
              <th>@lang('Status')</th>
              <th>@lang('Type')</th>
              <th>@lang('Serial')</th>
              <th>@lang('Action')</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($popups as $i => $popup)
              <tr>
                <td data-label="@lang('SL')">{{ $i + 1 }}</td>
                <td>
                  <img class="img-fluid rounded" style="max-height: 80px" src="{{ getImage($popup->image) }}" />
                </td>
                <td data-label="@lang('Name')">
                  {{ $popup->name }}
                </td>
                <td>
                  <form class="form--statusChange" action="{{ route('admin.popup.status', $popup) }}" method="POST">
                    @csrf @method('put')
                    <select class="form-select {{ isTrue($popup->status) ? 'bg-success' : 'bg-danger' }} text-light" name="status">
                      <option value="0" {{ !isTrue($popup->status) ? 'selected' : '' }}>Deactive</option>
                      <option value="1" {{ isTrue($popup->status) ? 'selected' : '' }}>Active</option>
                    </select>
                  </form>
                </td>
                <td data-label="@lang('Type')" class="d-flex flex-column">
                  <img class="img-fluid rounded" style="max-height: 70px"
                    src="{{ Vite::asset('resources/images/popups/popup-' . $popup->type . '.jpg') }}" />
                    <span>@lang('Type-'){{ $popup->type }}</span>
                </td>
                <td data-label="@lang('Serial')">{{ $popup->serial }}</td>
                <td>
                  <div class="d-flex justify-content-end">
                    <a class="btn btn-sm btn-outline--primary me-2" href="{{ route('admin.popups.edit', $popup) }}">
                      <i class="la la-pencil"></i>@lang('Edit')
                    </a>

                    <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                      data-action="{{ route('admin.popups.destroy', $popup) }}" data-question="Remove this popup?">
                      <i class="la la-times"></i>@lang('Remove')
                    </button>
                  </div>
                </td>
              </tr>
            @empty
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <x-confirmation-modal></x-confirmation-modal>
@endsection


@section('breadcrumb-plugins')
  <a href="{{ route('admin.popup.types') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-plus"></i>@lang('Add New')
  </a>
@endsection

@push('script')
    <script>
        $('.form--statusChange > select[name=status]').on('change', function() {
            $(this).closest('form').trigger('submit');
        });
    </script>
@endpush
