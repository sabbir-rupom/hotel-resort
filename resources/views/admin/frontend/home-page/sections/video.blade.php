@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-lg-6 offset-lg-3">
            <div class="form-group mb-3">
              <label> @lang('Video Section Title')</label>
              <input type="text" class="form-control" name="video_section_title"
                value="{{ homeSetting('video_section_title') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Video Section Subtitle')</label>
              <input type="text" class="form-control" name="video_section_subtitle"
                value="{{ homeSetting('video_section_subtitle') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Button')</label>
              <input type="text" class="form-control" name="video_section_button_text"
                value="{{ homeSetting('video_section_button_text') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Button URL')</label>
              <input type="url" class="form-control" name="video_section_button_url"
                value="{{ homeSetting('video_section_button_url') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Video URL')</label>
              <input type="url" class="form-control" name="video_section_url"
                value="{{ homeSetting('video_section_url') }}" required />
                <sub class="text--info">
                    @lang('Link will be formatted automatically after submitting the form')
                  </sub>
            </div>
            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
