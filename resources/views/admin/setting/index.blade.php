@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-none-30">
    <div class="col-lg-12 col-md-12 mb-30">
      <div class="card">
        <div class="card-body">
          <form action="" method="POST">
            @csrf
            <div class="row">
              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Site Title')</label>
                  <input class="form-control" type="text" name="site_name" required value="{{ $general->site_name }}">
                </div>
              </div>

              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Timezone')</label>
                  <select class="select2-basic" name="timezone">
                    @php
                      $defaultTimezone = $general->timezone ?? config('timezones.default', config('app.timezone', 'UTC'));
                      $timezones = config('timezones.all');
                      if (! is_array($timezones)) {
                          $identifiers = \DateTimeZone::listIdentifiers();
                          $timezones = array_combine($identifiers, $identifiers);
                      }
                    @endphp
                    @foreach ($timezones as $value => $timezone)
                      <option {{ $defaultTimezone == $value ? 'selected' : '' }} value="{{ $value }}">
                        {{ $timezone }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Currency')</label>
                  <input class="form-control" type="text" name="cur_text" required value="{{ $general->cur_text }}">
                </div>
              </div>
              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Currency Symbol')</label>
                  <input class="form-control" type="text" name="cur_sym" required value="{{ $general->cur_sym }}">
                </div>
              </div>

              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Support Email')</label>
                  <input class="form-control" type="text" name="support_email" required
                    value="{{ @$general->support_email }}">
                </div>
              </div>
              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label>@lang('Support Contact')</label>
                  <input class="form-control" type="text" name="support_contact" required
                    value="{{ @$general->support_contact }}">
                </div>
              </div>

              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label>@lang('Address')</label>
                  <input class="form-control" type="text" name="company_address" required
                    value="{{ @$general->company_address }}">
                </div>
              </div>
              <div class="col-md-3 col-sm-6">
                <div class="form-group">
                  <label>@lang('Latitude')</label>
                  <input class="form-control" type="text" name="company_latitude"
                    value="{{ @$general->company_latitude }}">
                </div>
              </div>
              <div class="col-md-3 col-sm-6">
                <div class="form-group">
                  <label>@lang('Longitude')</label>
                  <input class="form-control" type="text" name="company_longitude"
                    value="{{ @$general->company_longitude }}">
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-group">
                  <label>@lang('Google Map Location') ( @lang('iframe Embedded') )</label>
                  <textarea rows="4" class="form-control" name="company_gmap">{!! @$general->company_gmap !!}</textarea>
                </div>
              </div>

              <div class="col-sm-12">
                <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
