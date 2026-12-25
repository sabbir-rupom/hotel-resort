@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="{{ route('admin.home-page.section.customize') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-3">
          <div class="col-lg-4 offset-lg-1 col-md-6">

            <div class="form-group">
              <label>@lang('Search Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($searchEnable) checked @endif name="enable[search]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">

            <div class="form-group">
              <label>@lang('Introduction Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($introEnable) checked @endif name="enable[introduction]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-1 col-md-6">
            <div class="form-group">
              <label>@lang('Featured Rooms Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($featuredRoomEnable) checked @endif name="enable[featured_room]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">
            <div class="form-group">
              <label>@lang('Featured Services Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($featuredServiceEnable) checked @endif name="enable[featured_service]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-1 col-md-6">
            <div class="form-group">
              <label>@lang('Statistics Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($statisticsEnable) checked @endif name="enable[statistics]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">
            <div class="form-group">
              <label>@lang('Video Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($videoEnable) checked @endif name="enable[video]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-1 col-md-6">
            <div class="form-group">
              <label>@lang('Featured Packages Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($featuredPackageEnable) checked @endif name="enable[featured_package]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">
            <div class="form-group">
              <label>@lang('Testimonial Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($testimonialEnable) checked @endif name="enable[testimonial]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-1 col-md-6">
            <div class="form-group">
              <label>@lang('Facilities Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Enable')" data-off="@lang('Disabled')"
                @if ($facilityEnable) checked @endif name="enable[facility]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">
            <div class="form-group">
              <label>@lang('Brands Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enable')"
                data-off="@lang('Disabled')" @if ($brandEnable) checked @endif name="enable[brand]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-1 col-md-6">
            <div class="form-group">
              <label>@lang('Top Footer Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enable')"
                data-off="@lang('Disabled')" @if ($topFooterEnable) checked @endif
                name="enable[top_footer]">
            </div>
          </div>

          <div class="col-lg-4 offset-lg-2 col-md-6">
            <div class="form-group">
              <label>@lang('Copyright Section')<sup>**</sup></label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enable')"
                data-off="@lang('Disabled')" @if ($copyrightEnable) checked @endif
                name="enable[copyright]">
            </div>
          </div>

          <div class="col-lg-10 offset-lg-1">
            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-3">@lang('Update')</button>
          </div>

        </div>
      </form>
    </div>
  </div>
@endsection
