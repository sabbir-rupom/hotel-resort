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
                  <th>@lang('Name')</th>
                  <th>@lang('Status')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($pages as $k => $page)
                  <tr>
                    <td data-label="@lang('S.N.')">{{ $k + 1 }}</td>
                    <td data-label="@lang('Name')">
                      {{ $page->name }}
                    </td>
                    <td data-label="@lang('Status')">
                      @php echo $page->statusBadge  @endphp
                    </td>
                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.custom-page.edit', $page) }}" class="btn btn-sm btn-outline--primary me-2">
                            <i class="la la-pencil"></i>@lang('Edit')
                        </a>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.custom-page.destroy', $page) }}" data-question="Delete this page?">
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

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <a href="{{ route('admin.custom-page.create') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-plus"></i>@lang('Add New')
  </a>
@endsection
