<div class="row mt-4 d-none configForm" id="twilio">
  <div class="col-md-12">
    <h6 class="mb-2">@lang('Twilio Configuration')</h6>
  </div>
  <div class="col-md-4">
    <div class="form-group">
      <label class="fw-bold">@lang('Account SID') </label>
      <input type="text" class="form-control" placeholder="@lang('Account SID')" name="account_sid"
        value="{{ @$general->sms_config->twilio->account_sid }}" />
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group">
      <label class="fw-bold">@lang('Auth Token') </label>
      <input type="text" class="form-control" placeholder="@lang('Auth Token')" name="auth_token"
        value="{{ @$general->sms_config->twilio->auth_token }}" />
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group">
      <label class="fw-bold">@lang('From Number') </label>
      <input type="text" class="form-control" placeholder="@lang('From Number')" name="from"
        value="{{ @$general->sms_config->twilio->from }}" />
    </div>
  </div>
</div>
