<div class="row mt-4 d-none configForm" id="custom">
  <div class="col-md-12">
    <h6 class="mb-2">@lang('Custom API')</h6>
  </div>
  <div class="col-md-12">
    <div class="form-group">
      <label class="fw-bold">@lang('API URL') </label>
      <div class="input-group">
        <span class="input-group-text">
          <select name="custom_api_method" class="method-select">
            <option value="get">@lang('GET')</option>
            <option value="post">@lang('POST')</option>
          </select>
        </span>
        <input type="text" class="form-control" name="custom_api_url"
          value="{{ @$general->sms_config->custom->url }}" placeholder="@lang('API URL')" />
      </div>
    </div>
  </div>
  <hr>
  <div class="row">
    <div class="col-md-12">
      <div class="table-responsive table-responsive--sm mb-3">
        <table class=" table align-items-center table--light">
          <thead>
            <tr>
              <th>@lang('Short Code') </th>
              <th>@lang('Description')</th>
            </tr>
          </thead>
          <tbody class="list">
            <tr>
              <td data-label="@lang('Short Code')">@{{ message }}</td>
              <td data-label="@lang('Description')">@lang('Message')</td>
            </tr>
            <tr>
              <td data-label="@lang('Short Code')">@{{ number }}</td>
              <td data-label="@lang('Description')">@lang('Number')</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border--dark mb-3">
        <div class="card-header bg--dark d-flex justify-content-between">
          <h5 class="text-white">@lang('Headers')</h5>
          <button type="button" class="btn btn-sm btn-outline-light float-right addHeader"><i
              class="la la-fw la-plus"></i>@lang('Add') </button>
        </div>
        <div class="card-body">
          <div class="headerFields">
            @isset($general->sms_config->custom)
              @for ($i = 0; $i < count($general->sms_config->custom->headers->name); $i++)
                <div class="row mt-3">
                  <div class="col-md-5">
                    <input type="text" name="custom_header_name[]" class="form-control"
                      value="{{ @$general->sms_config->custom->headers->name[$i] }}" placeholder="@lang('Headers Name')">
                  </div>
                  <div class="col-md-5">
                    <input type="text" name="custom_header_value[]" class="form-control"
                      value="{{ @$general->sms_config->custom->headers->value[$i] }}" placeholder="@lang('Headers Value')">
                  </div>
                  <div class="col-md-2">
                    <button type="button" class="btn btn--danger btn-block removeHeader h-100"><i
                        class="las la-times"></i></button>
                  </div>
                </div>
              @endfor
            @endisset
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border--dark mb-3">
        <div class="card-header bg--dark d-flex justify-content-between">
          <h5 class="text-white">@lang('Body')</h5>
          <button type="button" class="btn btn-sm btn-outline-light float-right addBody"><i
              class="la la-fw la-plus"></i>@lang('Add') </button>
        </div>
        <div class="card-body">
          <div class="bodyFields">
            @isset($general->sms_config->custom)
              @for ($i = 0; $i < count($general->sms_config->custom->body->name); $i++)
                <div class="row mt-3">
                  <div class="col-md-5">
                    <input type="text" name="custom_body_name[]" class="form-control"
                      value="{{ @$general->sms_config->custom->body->name[$i] }}" placeholder="@lang('Body Name')">
                  </div>
                  <div class="col-md-5">
                    <input type="text" name="custom_body_value[]"
                      value="{{ @$general->sms_config->custom->body->value[$i] }}" class="form-control"
                      placeholder="@lang('Body Value')">
                  </div>
                  <div class="col-md-2">
                    <button type="button" class="btn btn--danger btn-block removeBody h-100"><i
                        class="las la-times"></i></button>
                  </div>
                </div>
              @endfor
            @endisset

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
