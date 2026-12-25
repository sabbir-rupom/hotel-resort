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
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($categories as $item)
                  <tr>
                    <td data-label="@lang('S.N.')">{{ $categories->firstItem() + $loop->index }}</td>
                    <td data-label="@lang('Name')">
                      {{ $item->name }}
                    </td>

                    <td data-label="@lang('Action')">
                      <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn"
                        data-resource="{{ $item }}" data-modal_title="@lang('Update Category')" data-method="put">
                        <i class="la la-pencil"></i>@lang('Edit')
                      </button>
                      @if ($item->id > 1)
                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.blog-categories.destroy', $item->id) }}"
                          data-question="Delete this blog category?">
                          <i class="la la-times"></i>@lang('Delete')
                        </button>
                      @endif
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
        @if ($categories->hasPages())
          <div class="card-footer py-4">
            {{ paginateLinks($categories) }}
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Add METHOD MODAL --}}
  <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"> @lang('Add Category')</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
          </button>
        </div>
        <form action="{{ route('admin.blog-categories.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label> @lang('Category Name')</label>
              <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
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

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Blog Category')">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection
