<form action="{{ route('admin.home-page.intro.save') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="d-block mb-3">
    <label>@lang('Intro Image') <sup class="text-danger">*</sup></label>
    <div class="image-upload">
      <div class="image-upload">
        <div class="thumb">
          <div class="avatar-preview">
            <div class="profilePicPreview" style="background-image: url({{ getImage(homeSetting('intro_image')) }})">
            </div>

          </div>
          <div class="avatar-edit">
            <input type="file" class="profilePicUpload" id="introPicUpload" accept=".png, .jpg, .jpeg, .gif"
              name="intro_image">
            <label for="introPicUpload" class="bg--success">@lang('Choose Image')</label>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label> @lang('Primary Title')</label>
    <input type="text" class="form-control" name="intro_primary_title"
      value="{{ homeSetting('intro_primary_title') }}" required />
  </div>
  <div class="form-group">
    <label> @lang('Secondary Title')</label>
    <input type="text" class="form-control" name="intro_secondary_title"
      value="{{ homeSetting('intro_secondary_title') }}" required />
  </div>
  <div class="form-group">
    <label> @lang('Intro Text')</label>
    <textarea class="form-control" name="intro_text" required rows="3">{{ homeSetting('intro_text') }}</textarea>
  </div>

  <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Save')</button>
  </div>

</form>
