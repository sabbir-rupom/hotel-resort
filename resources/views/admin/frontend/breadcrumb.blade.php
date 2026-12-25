@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-4">
              <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="d-block">
                  <label>@lang('Breadcrumb') <sup class="text-danger">*</sup></label>
                  <div class="image-upload">
                    <div class="image-upload">
                      <div class="thumb">
                        <div class="avatar-preview">
                          <div class="profilePicPreview itemPreview"
                            style="background-image: url({{ getImage('uploads/breadcrumb.png') . '?' . time() }})">
                          </div>

                        </div>
                        <div class="avatar-edit">
                          <input type="file" class="profilePicUpload" id="breadcrumbPicUpload"
                            accept=".png, .jpg, .jpeg, .gif" name="breadcrumb_image">
                          <label for="breadcrumbPicUpload" class="bg--success">@lang('Browse File')</label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn--primary w-100 h-45 mt-4">@lang('Submit')</button>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
