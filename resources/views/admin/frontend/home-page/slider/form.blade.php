<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Brand')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.home-page.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="type" value="{{ $type ?? 'home' }}">

          <div class="form-group form-image">
            <label>@lang('Image')<sup class="text-danger">*</sup></label>
            <div class="d-block">
              <input type="file" name="image" class="w-100 form-control show-preview" accept=".png, .jpg, .jpeg" />
            </div>
            <div class="preview-image d-none mt-3">
              <img class="img-fluid rounded" src="" title="Preview Image" />
            </div>

            <sub class="mt-3 text--info">
              @lang('Recommended resolution 100x100 ; Will be converted automatically')
            </sub>
          </div>

          <div class="form-group">
            <label> @lang('Title')</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required />
          </div>

          <div class="form-group">
            <label> @lang('Subtitle')</label>
            <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle') }}" required />
          </div>

          <div class="form-group">
            <label> @lang('Button Text')</label>
            <input type="text" class="form-control" name="button_text" value="{{ old('button_text', 'Submit') }}" />
          </div>

          <div class="form-group">
            <label> @lang('Button URL')</label>
            <input type="text" class="form-control" name="button_url" value="{{ old('button_url', '#') }}" />
          </div>

          <div class="form-group">
            <label> @lang('Serial')</label>
            <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1"
              required>
            <sub class="text--info">
              @lang('The higher the serial number is, the later the slider will be shown')
            </sub>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn--primary w-100 h-45">@lang('Save')</button>
        </div>
      </form>
    </div>
  </div>
</div>
