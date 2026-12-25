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
                  <th>@lang('Category')</th>
                  <th>@lang('Caption')</th>
                  <th>@lang('Image')</th>
                  <th>@lang('Serial')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($galleryImages as $galleryImage)
                  @php
                    $imageFull = getImage(rtrim(getFilePath('galleryImage'), '/') . '/' . $galleryImage->image);
                    $imageThumb = getImage(rtrim(getFilePath('galleryImage'), '/') . '/thumb_' . $galleryImage->image);
                  @endphp
                  <tr>
                    <td data-label="@lang('SL')">{{ $galleryImages->firstItem() + $loop->iteration - 1 }}</td>
                    <td data-label="@lang('Category')">
                      {{ $galleries->get($galleryImage->gallery_id) }}
                    </td>
                    <td data-label="@lang('Caption')">
                      {{ $galleryImage->caption }}
                    </td>
                    <td>
                      <img class="img-fluid rounded" style="max-height: 100px" src="{{ $imageThumb }}" />
                    </td>
                    <td data-label="@lang('Serial')">
                      {{ $galleryImage->serial }}
                    </td>

                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                          data-resource="{{ $galleryImage }}" data-modal_title="@lang('Update Gallery Image')"
                          data-url="{{ route('admin.gallery-images.update', $galleryImage) }}"
                          data-image={{ $imageFull }} data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.gallery-images.destroy', $galleryImage) }}"
                          data-question="Remove this image?">
                          <i class="la la-times"></i>@lang('Remove')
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
        @if ($galleryImages->hasPages())
          <div class="card-footer py-4">
            {{ paginateLinks($galleryImages) }}
          </div>
        @endif
      </div>

    </div>
  </div>

  {{-- GALLERY SAVE METHOD MODAL --}}
  @include('admin.gallery.image.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Gallery Image')"
    data-url="{{ route('admin.gallery-images.store') }}">
    <i class="las la-plus"></i>@lang('Add Image')
  </button>
@endsection
