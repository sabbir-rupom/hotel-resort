@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-none-30">
    <div class="col-lg-12 col-md-12 mb-30">
      <div class="card">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
              <form action="" method="POST">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('Currency Text')</label>
                      <input class="form-control" type="text" name="cur_text" required
                        value="{{ $general->cur_text ?? 'USD' }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('Currency Text Position')</label>
                      <select class="form-control form-select" name="cur_text_position" required>
                        <option value="left" {{ ($general->cur_text_position ?? 'left') == 'left' ? 'selected' : '' }}>
                          @lang('Left')
                        </option>
                        <option value="right" {{ ($general->cur_text_position ?? '') == 'right' ? 'selected' : '' }}>
                          @lang('Right')
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('Currency Symbol')</label>
                      <input class="form-control" type="text" name="cur_sym" required
                        value="{{ $general->cur_sym ?? '$' }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>@lang('Currency Symbol Position')</label>
                      <select class="form-control form-select" name="cur_symbol" required>
                        <option value="left"
                          {{ ($general->cur_symbol_position ?? 'left') == 'left' ? 'selected' : '' }}>
                          @lang('Left')
                        </option>
                        <option value="right" {{ ($general->cur_symbol_position ?? '') == 'right' ? 'selected' : '' }}>
                          @lang('Right')
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group">
                      <label>@lang('Base Currency Rate')</label>

                      <div class="input-group">
                        <span class="input-group-text h-45">1 USD =</span>
                        <input type="text" name="cur_base_rate" class="form-control" min="1"
                        value="{{ number_format($general->cur_base_rate ?? 1, 2) }}">
                        <span class="input-group-text h-45">{{ $general->cur_text ?? 'USD' }}</span>
                      </div>
                    </div>
                  </div>

                </div>

                <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
