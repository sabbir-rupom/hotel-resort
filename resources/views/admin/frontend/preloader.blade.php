@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-none-30">
    <div class="col-md-12 mb-30">
      <div class="card bl--5-primary">
        <div class="card-body">
          <p class="fw-bold text--info">@lang('If the preloader are not changed after you update from this page, please clear the cache from your browser.')</p>
        </div>
      </div>
    </div>
    <div class="col-md-12 mb-30">
      <div class="card">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-4">
              <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label>@lang('Status')</label>
                  <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                    data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enable')"
                    data-off="@lang('Disabled')" @if (getSetting('preloader_status', 0)) checked @endif name="preloader_status">
                </div>
                <div class="d-block">
                  <label>@lang('Preloader') <sup class="text-danger">*</sup></label>
                  <div class="image-upload">
                    <div class="thumb">
                      <div class="avatar-preview">
                        <div class="profilePicPreview preloaderPreview"
                          style="background-image: url({{ getImage(getSetting('preloader_image'), '?' . time()) }})">
                          <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                        </div>

                      </div>
                      <div class="avatar-edit">
                        <input type="file" class="profilePicUpload" id="profilePicUpload1"
                          accept=".png, .jpg, .jpeg, .gif" name="preloader_image">
                        <label for="profilePicUpload1" class="bg--primary">@lang('Browse File')</label>
                      </div>
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn--primary w-100 h-45 mt-4">@lang('Submit')</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
