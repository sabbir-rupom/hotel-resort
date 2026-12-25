<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Testimonial')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.home-page.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Title')</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
          </div>

          <div class="form-group">
            <label> @lang('Designation')</label>
            <input type="text" class="form-control" name="designation" value="{{ old('designation') }}">
          </div>

          <div class="form-group">
            <label> @lang('Comment')</label>
            <textarea class="form-control" name="comment" rows="3" required>{{ old('comment') }}</textarea>
          </div>

          <div class="form-group form-image">
            <label>@lang('Profile Image')</label>
            <div class="d-block">
              <input type="file" name="profile_image" class="w-100 form-control show-preview"
                accept=".png, .jpg, .jpeg" />
            </div>
            <div class="preview-image text-center d-none mt-3">
              <img class="img-fluid rounded" src="" title="Preview Image" />
            </div>

            <sub class="mt-3 text--info">
              @lang('Recommended resolution 300x300 ; Will be converted automatically')
            </sub>
          </div>

          <div class="form-group form-image">
            <label>@lang('Section Image')</label>
            <div class="d-block">
              <input type="file" name="section_image" class="w-100 form-control show-preview"
                accept=".png, .jpg, .jpeg" />
            </div>
            <div class="preview-image d-none mt-3">
              <img class="img-fluid rounded" src="" title="Preview Image" />
            </div>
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

<x-confirmation-modal></x-confirmation-modal>
