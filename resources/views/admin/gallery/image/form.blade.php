<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Gallery Image')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.gallery-images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Gallery Category')</label>
            <select class="form-control form-select" name="gallery_id" required>
                <option selected>Please Select</option>
                @if ($galleries)
                    @foreach ($galleries as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                @endif
            </select>
          </div>

          <div class="form-group">
            <label> @lang('Caption')</label>
            <textarea class="form-control" name="caption" rows="2">{{ old('caption') }}</textarea>
          </div>

          <div class="form-group form-image">
            <label>@lang('Image') <sup class="text-danger">*</sup></label>
            <div class="d-block">
              <input type="file" name="image" class="w-100 form-control show-preview" accept=".png, .jpg, .jpeg" />
            </div>
            <div class="preview-image d-none mt-3 text-center">
              <img class="img-fluid rounded" src="" title="Preview Image" />
            </div>

            <sub class="mt-3 text--info">
                Recommended resolution 1280x750 ; Will be converted automatically
            </sub>
          </div>

          <div class="form-group">
            <label> @lang('Serial')</label>
            <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1"
              required>
            <sub class="text--info">
              @lang('The higher the serial number is, the later the gallery image will be shown')
            </sub>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
        </div>
      </form>
    </div>
  </div>
</div>
