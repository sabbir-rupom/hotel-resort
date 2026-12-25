<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Language')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.setting.languages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Language Name')</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
          </div>
          <div class="form-group">
            <label> @lang('Native Form')</label>
            <input type="text" class="form-control" name="native" value="{{ old('native') }}" required>
          </div>
          <div class="form-group">
            <label> @lang('Code')</label>
            <input type="text" class="form-control" name="code" value="{{ old('code') }}" required>
          </div>

          <div class="form-group form-image">
            <label>@lang('Flag Image')</label>
            <div class="d-flex w-100 justify-content-between">
              <input type="file" name="image" class="mw-50 form-control show-preview me-2"
                accept=".png, .jpg, .jpeg" />

              <div class="preview-image d-flex justify-content-center align-items-center">
                <img class="img-fluid rounded" src="" title="Preview Image" />
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>@lang('Is Default')<sup>**</sup></label>
            <input type="checkbox" data-width="100%" data-toggle="toggle" data-height="50" data-onstyle="-success" data-offstyle="-danger"
              data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"name="is_default">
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
