@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-lg-6 offset-lg-3">
            <div class="d-block mb-3">
              <div class="image-upload">
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview"
                        style="background-image: url({{ getImage(homeSetting('faq_section_image')) }})">
                      </div>

                    </div>
                    <div class="avatar-edit">
                      <input type="file" class="profilePicUpload" id="facilityPicUpload"
                        accept=".png, .jpg, .jpeg, .gif" name="faq_section_image">
                      <label for="facilityPicUpload" class="bg--success">@lang('Choose Image')</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mb-3">
              <label> @lang('FAQ Section Title')</label>
              <input type="text" class="form-control" name="faq_section_title"
                value="{{ homeSetting('faq_section_title') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('FAQ Section Subtitle')</label>
              <input type="text" class="form-control" name="faq_section_subtitle"
                value="{{ homeSetting('faq_section_subtitle') }}" required />
            </div>
            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
