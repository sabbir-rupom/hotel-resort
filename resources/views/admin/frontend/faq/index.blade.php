@extends('admin.layouts.app')
@section('panel')
  <form id="form--search" action="{{ route('admin.faqs.index') }}">
    <div class="row">
      <div class="col-md-4 mb-3">
        <select class="form-control form-select" name="language">
          <option value="all" {{ $language === 'all' ? 'selected' : '' }}>All Language</option>

          @foreach ($languages as $id => $name)
            <option value="{{ $id }}" {{ $language == $id ? 'selected' : '' }}>{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 offset-md-4 mb-3">
        <div class="d-flex justify-content-end">
          <div class="input-group">
            <input type="text" name="search" class="form-control bg--white" value="{{ old('search') }}" placeholder="@lang('Search')...">
            <button class="btn btn--primary input-group-text"><i class="fa fa-search"></i></button>
          </div>
        </div>
      </div>
    </div>
  </form>
  <div class="row">
    <div class="col-lg-12">
      <div class="card b-radius--10">
        <div class="card-body p-0">
          <div class="table-responsive--md table-responsive">
            <table class="table--light style--two table">
              <thead>
                <tr>
                  <th>@lang('S.N.')</th>
                  <th>@lang('Question')</th>
                  <th>@lang('Serial')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody>
                @forelse($faqs as $k => $faq)
                  <tr>
                    <td data-label="@lang('S.N.')">{{ $k + 1 }}</td>
                    <td data-label="@lang('Question')">
                      {{ $faq->question }}
                    </td>
                    <td data-label="@lang('Serial')">
                      {{ $faq->serial }}
                    </td>
                    <td data-label="@lang('Action')">
                      <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                          data-resource="{{ $faq }}" data-modal_title="@lang('Update FAQ')" data-has_status="1"
                          data-url="{{ route('admin.faqs.update', $faq) }}" data-method="put">
                          <i class="la la-pencil"></i>@lang('Edit')
                        </button>

                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                          data-action="{{ route('admin.faqs.destroy', $faq) }}"
                          data-question="Delete this FAQ?">
                          <i class="la la-times"></i>@lang('Delete')
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                  </tr>
                @endforelse

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- FAQ SAVE METHOD MODAL --}}
  @include('admin.frontend.faq.form')

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Faq')"
    data-url="{{ route('admin.faqs.store') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </button>
@endsection

@push('script')
  <script>
    $(function() {
      $('#form--search [name="language"]').on('change', function() {
        $(this).closest('form').trigger('submit');
      });

      $(document).on("keypress", '[name="search"]', function(e) {
        if (e.which == 13) {
          $(this).closest('form').trigger('submit');
        }
      });

    });
  </script>
@endpush
