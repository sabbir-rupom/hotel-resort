@extends('frontend.layouts.user-panel')

@section('title')
  @lang($pageTitle)
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{!! __($pageTitle) !!}" item0="{!! __('User') !!}"
    item1="{!! __('Payment') !!}" />
@endsection

@section('panel')
  <div class="col-md-10">
    <div class="card custom--card payment-card">
      <div class="card-header">
        <h5 class="card-title">{{ __($pageTitle) }}</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('user.deposit.manual.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="col-md-12 text-center">
              <p class="mt-2 mb-4 text-center">@lang('You have requested') <b class="text--success">{{ showAmount($data['amount']) }}
                  {{ __($general->cur_text) }}</b> , @lang('Please pay')
                <b class="text--success">{{ showAmount($data['final_amo']) . ' ' . $data['method_currency'] }} </b>
                @lang('for successful payment')
              </p>
              <h4 class="text-center">@lang('Please follow the instruction below')</h4>

              <p class="my-3 text-center">{!! sanitizeHtml($data->gateway->description ?? '') !!}</p>

            </div>

            <x-viser-form identifier="id" identifierValue="{{ $gateway->form_id }}"></x-viser-form>

            <div class="col-md-12">
              <button type="submit" class="btn btn-primary p-3 w-100">@lang('Pay Now')</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
