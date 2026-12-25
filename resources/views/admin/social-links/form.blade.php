<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Social Link')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.social-links.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Title')</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
          </div>

          <div class="switch-icon-form">
            {{-- <button type="button" class="switch bg-warning text-light px-1 rounded mb-1" title="Switch Icon/Image Input">
                    <i class="las la-toggle-off"></i>
                </button> --}}
            <div class="form-group form-icon">
              <label>@lang('Icon')</label>
              <div class="input-group">
                <input type="text" class="form-control iconPicker icon" autocomplete="off" name="icon">
                <span class="input-group-text input-group-addon" data-icon="las la-home" role="iconpicker"></span>
              </div>
            </div>
            <div class="form-group form-image">
              <label>@lang('or, Image')</label>
              <div class="d-flex w-100 justify-content-between">
                <input type="file" name="image" class="mw-50 form-control show-preview me-2"
                  accept=".png, .jpg, .jpeg" />

                <div class="preview-image text-center">
                  <img class="img-fluid rounded" style="max-height: 54px" src="" title="Preview Image" />
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label> @lang('Web URL')</label>
            <input type="text" class="form-control" name="url" value="{{ old('url') }}" required>
          </div>
          <div class="form-group">
            <label> @lang('Serial')</label>
            <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1"
              required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
        </div>
      </form>
    </div>
  </div>
</div>
