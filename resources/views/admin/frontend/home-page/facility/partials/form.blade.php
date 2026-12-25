<form action="{{ route('admin.home-page.section.facility') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-block mb-3">
      <label>@lang('Intro Image') <sup class="text-danger">*</sup></label>
      <div class="image-upload">
        <div class="image-upload">
          <div class="thumb">
            <div class="avatar-preview">
              <div class="profilePicPreview" style="background-image: url({{ getImage(homeSetting('facility_section_image')) }})">
              </div>

            </div>
            <div class="avatar-edit">
              <input type="file" class="profilePicUpload" id="facilityPicUpload" accept=".png, .jpg, .jpeg, .gif"
                name="facility_section_image">
              <label for="facilityPicUpload" class="bg--success">@lang('Choose Image')</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label> @lang('Section Title')</label>
      <input type="text" class="form-control" name="facility_section_title"
        value="{{ homeSetting('facility_section_title') }}" required />
    </div>
    <div class="form-group">
      <label> @lang('Section Subtitle')</label>
      <input type="text" class="form-control" name="facility_section_subtitle"
        value="{{ homeSetting('facility_section_subtitle') }}" required />
    </div>

    <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-2">@lang('Save')</button>
    </div>

  </form>
