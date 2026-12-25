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
                  <th>@lang('SL')</th>
                  <th>@lang('Title')</th>
                  <th>@lang('Image Count')</th>
                  <th>@lang('Status')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($galleries as $gallery)
                  <tr>
                    <td data-label="@lang('SL')">{{ $galleries->firstItem() + $loop->iteration - 1 }}</td>
                    <td data-label="@lang('Title')">
                      {{ $gallery->title }}
                    </td>
                    <td>
                      <a href="#">
                        {{ $gallery->gallery_images_count }}
                      </a>
                    </td>
                    <td data-label="@lang('Status')">
                      @php echo $gallery->statusBadge  @endphp
                    </td>

                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                          data-resource="{{ $gallery }}" data-modal_title="@lang('Update Gallery Category')" data-has_status="1"
                          data-url="{{ route('admin.galleries.update', $gallery) }}" data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.galleries.destroy', $gallery) }}"
                          data-question="Delete this gallery?">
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

        @if ($galleries->hasPages())
          <div class="card-footer py-4">
            {{ paginateLinks($galleries) }}
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- GALLERY SAVE METHOD MODAL --}}
  @include('admin.gallery.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Category')"
    data-url="{{ route('admin.galleries.store') }}">
    <i class="las la-plus"></i>@lang('Add New')
  </button>
@endsection
