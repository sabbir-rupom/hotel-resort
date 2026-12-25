@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-lg-6 offset-lg-3">
            <div class="form-group mb-3">
              <label> @lang('Room Section Title')</label>
              <input type="text" class="form-control" name="room_section_title"
                value="{{ homeSetting('room_section_title') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Room Section Subtitle')</label>
              <input type="text" class="form-control" name="room_section_subtitle"
                value="{{ homeSetting('room_section_subtitle') }}" required />
            </div>
            <div class="form-group mb-3">
              <label> @lang('Room Section Text')</label>
              <textarea name="room_section_text" class="form-control" required rows="3">{{ homeSetting('room_section_text') }}</textarea>
            </div>
            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
