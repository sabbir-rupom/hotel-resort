<div class="row mt-4 d-none configForm" id="sslcommerz">
    <div class="col-md-12">
      <h6 class="mb-2">@lang('SSLCommerz Configuration')</h6>
    </div>
    <div class="col-md-4">
      <div class="form-group">
        <label class="fw-bold">@lang('Secret ID') </label>
        <input type="text" class="form-control" placeholder="@lang('Secret ID')" name="secret_id"
          value="{{ $general->sms_config->sslcommerz->secret_id ?? '' }}" />
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group">
        <label class="fw-bold">@lang('API TOKEN') </label>
        <input type="text" class="form-control" placeholder="@lang('API Token')" name="api_token"
          value="{{ $general->sms_config->sslcommerz->api_token ?? '' }}" />
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group">
        <label class="fw-bold">@lang('CSMS ID') </label>
        <input type="text" class="form-control" placeholder="@lang('CSMS ID')" name="csms_id"
          value="{{ $general->sms_config->sslcommerz->csms_id ?? '' }}" />
      </div>
    </div>
    <div class="col-md-12">
      <div class="form-group">
        <label class="fw-bold">@lang('API URL') </label>
        <input type="text" class="form-control" placeholder="@lang('API Url')" name="api_url"
          value="{{ @$general->sms_config->sslcommerz->api_url }}" />
      </div>
    </div>
  </div>
