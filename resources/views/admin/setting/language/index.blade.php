@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-md-12 mb-30">
      <div class="card bl--5-primary">
        <div class="card-body">
          <p class="text--primary">@lang('While you are adding a new keyword, it will only add to this current language only. Please be careful on entering a keyword, please make sure there is no extra space. It needs to be exact and case-sensitive.')</p>
        </div>
      </div>
    </div>
    <div class="col-lg-12">
      <div class="card b-radius--10 ">
        <div class="card-body p-0">
          <div class="table-responsive--sm table-responsive">
            <table class="table table--light style--two custom-data-table">
              <thead>
                <tr>
                  <th>@lang('Language Name')</th>
                  <th>@lang('Native')</th>
                  <th>@lang('Code')</th>
                  <th>@lang('Default')</th>
                  <th>@lang('Actions')</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($languages as $language)
                  <tr>
                    <td data-label="@lang('Language Name')">
                        {{ $language->name }}
                    </td>
                    <td data-label="@lang('Native')">
                        {{ $language->native }}
                    </td>
                    <td data-label="@lang('Code')">
                        <strong>{{ $language->code }}</strong>
                    </td>
                    <td data-label="@lang('Default')">
                      @if ($language->is_default == 1)
                        <span class="text--small badge font-weight-normal badge--success">@lang('Default')</span>
                      @else
                        <span class="text--small badge font-weight-normal badge--warning">@lang('Selectable')</span>
                      @endif
                    </td>
                    <td data-label="@lang('Action')">
                      <div class="button--group">
                        <a href="{{ route('admin.setting.translations.index', ['code' => $language->code]) }}" class="btn btn-sm btn-outline--success">
                          <i class="la la-code"></i> @lang('Translate')
                        </a>
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn btn-edit me-2"
                          data-resource="{{ $language }}" data-modal_title="@lang('Update Language')"
                          data-url="{{ route('admin.setting.languages.update', $language) }}" data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        @if ($language->id > 1)
                          <button class="btn btn-sm btn-outline--danger confirmationBtn"
                            data-question="@lang('Are you sure to remove this language from this system?')"
                            data-action="{{ route('admin.setting.languages.destroy', $language) }}">
                            <i class="la la-trash"></i> @lang('Remove')
                          </button>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                  </tr>
                @endforelse
              </tbody>
            </table><!-- table end -->
          </div>
        </div>
      </div><!-- card end -->
    </div>
  </div>

  {{-- Form Modal --}}
  @include('admin.setting.language.partials.form-modal')
@endsection


@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Language')"
    data-url="{{ route('admin.setting.languages.store') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection
