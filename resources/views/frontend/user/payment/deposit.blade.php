@extends('frontend.layouts.user-panel')

@section('title')
  @lang($pageTitle)
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __($pageTitle) !!}" item0="{!! __('User') !!}"
    item1="{!! __('Payment') !!}" />
@endsection

@section('panel')
  <div class="col-lg-10">
    <form id="form--userPayment" action="{{ route('user.deposit.insert') }}" method="post">
      @csrf
      <input type="hidden" name="method_code">
      <input type="hidden" name="currency">
      <div class="card custom--card payment-card">
        <div class="card-header">
          <h5 class="card-title">@lang('Payment')</h5>
        </div>
        <div class="card-body">
          <div class="input-wrap">
            <label class="form-label">@lang('Select Gateway')</label>
            <select class="nice-select" name="gateway" required>
              <option value="">@lang('Select One')</option>
              @foreach ($gatewayCurrency as $data)
                <option value="{{ $data->method_code }}" @selected(old('gateway') == $data->method_code) data-gateway="{{ $data }}">
                  {{ $data->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="input-wrap">
            <label class="form-label">@lang('Amount')</label>
            <div class="input-group">
              <input type="number" step="any" name="amount" class="form-control nice-input"
                value="{{ session()->get('amount') }}" required>
              <span class="input-group-text">{{ $general->cur_text }}</span>
            </div>
          </div>

          <div class="mt-4">
            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between">
                <span>@lang('Limit')</span>
                <span><span class="min fw-bold">0</span> {{ __($general->cur_text) }} - <span class="max fw-bold">0</span>
                  {{ __($general->cur_text) }}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>@lang('Charge')</span>
                <span><span class="charge fw-bold">0</span> {{ __($general->cur_text) }}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>@lang('Payable')</span> <span><span class="payable fw-bold"> 0</span>
                  {{ __($general->cur_text) }}</span>
              </li>
              <li class="list-group-item justify-content-between d-none rate-element">

              </li>
              <li class="list-group-item justify-content-between d-none in-site-cur">
                <span>@lang('In') <span class="base-currency"></span></span>
                <span class="final_amo fw-bold">0</span>
              </li>
            </ul>
          </div>

          <button type="submit" class="btn btn-primary p-3 w-100 mt-3">@lang('Submit')</button>
        </div>
      </div>
    </form>
  </div>
@endsection

@push('script')
  <script>
    const rateElement =
      `<span class="fw-bold">{{ __('Conversion Rate') }}</span> <span><span  class="fw-bold">1 {{ __($general->cur_text) }} = <span class="rate">__rate__</span>  <span class="base-currency">__resource_currency__</span></span></span>`, rateCurrency = '{{ $general->cur_text }}';
  </script>

  @vite('resources/frontend/js/payment.js')
@endpush
