@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-lg-6 offset-lg-3">
            <div class="form-group mb-3">
              <label> @lang('Service Section Title')</label>
              <input type="text" class="form-control" name="service_section_title"
                value="{{ homeSetting('service_section_title') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Service Section Subtitle')</label>
              <input type="text" class="form-control" name="service_section_subtitle"
                value="{{ homeSetting('service_section_subtitle') }}" required />
            </div>
            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
