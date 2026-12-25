@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-lg-6 offset-lg-3">
            <div class="d-block mb-3">
              <label>@lang('Breadcrumb') <sup class="text-danger">*</sup></label>
              <div class="image-upload">
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview itemPreview"
                        style="background-image: url({{ getImage(homeSetting('theme_version_static_image')) }})">
                      </div>

                    </div>
                    <div class="avatar-edit">
                      <input type="file" class="profilePicUpload" id="staticImagePicUpload"
                        accept=".png, .jpg, .jpeg, .gif" name="image">
                      <label for="staticImagePicUpload" class="bg--success">@lang('Choose Image')</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label> @lang('Title')</label>
              <input type="text" class="form-control" name="title"
                value="{{ homeSetting('theme_version_static_title') }}" required />
            </div>
            <div class="form-group">
              <label> @lang('Subtitle')</label>
              <input type="text" class="form-control" name="subtitle"
                value="{{ homeSetting('theme_version_static_subtitle') }}" required />
            </div>
            <div class="form-group">
              <label> @lang('Button Name')</label>
              <input type="text" class="form-control" name="button_text"
                value="{{ homeSetting('theme_version_static_button_text') }}" required />
            </div>
            <div class="form-group">
              <label> @lang('Button URL')</label>
              <input type="text" class="form-control" name="button_url"
                value="{{ homeSetting('theme_version_static_button_url') }}" required />
            </div>

            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
