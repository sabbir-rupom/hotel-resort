@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-none-30">
    <div class="col-lg-12 col-md-12 mb-30">
      <div class="card">
        <div class="card-body">
          <form action="" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-lg-6 col-md-12">
                <label>@lang('Footer Logo') <sup class="text-danger">*</sup></label>
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview footerLogoPreview"
                        style="background-image: url({!! getImage(getSetting('footer_logo')) !!})">
                        <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                      </div>

                    </div>
                    <div class="avatar-edit">
                      <input type="file" class="profilePicUpload" id="footerLogoUpdate"
                        accept=".png, .jpg, .jpeg, .gif" name="footer_logo">
                      <label for="footerLogoUpdate" class="bg--success">@lang('Browse File')</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-md-12">
                <div class="form-group">
                  <label>@lang('About Information')</label>
                  <textarea rows="4" class="form-control" name="footer_about">{!! getSetting('footer_about') !!}</textarea>
                </div>
                <div class="form-group">
                  <label>@lang('Footer Text')</label>
                  <textarea rows="4" class="form-control" name="footer_text" required>{!! getSetting('footer_text') !!}</textarea>
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>

          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
