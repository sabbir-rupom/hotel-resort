<div class="table-responsive--md table-responsive">
  <table class="table--light style--two table">
    <thead>
      <tr>
        <th>@lang('Icon')</th>
        <th>@lang('Title')</th>
        <th>@lang('Amount')</th>
        <th>@lang('Serial')</th>
        <th>@lang('Action')</th>
      </tr>
    </thead>
    <tbody>
      @forelse($counters as $key => $data)
        <tr>
          <td data-label="@lang('Icon')">
            @if (isset($data['image']) && $data['image'])
              <img src="{{ getImage($data['image']) }}" alt="Icon Image" class="img-fluid rounded-circle"
                style="max-height: 45px" />
            @else
              {!! $data['icon'] !!}
            @endif
          </td>

          <td data-label="@lang('Title')">
            {{ $data['title'] }}
          </td>

          <td data-label="@lang('Amount')">
            {{ $data['amount'] }}
          </td>

          <td data-label="@lang('Serial')">
            {{ $data['serial'] }}
          </td>

          <td data-label="@lang('Action')">
            <div class="d-flex justify-content-end">
              <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                data-resource="{{ json_encode($data) }}" data-modal_title="@lang('Update Counter Info')"
                data-url="{{ route('admin.home-page.intro.counter', ['slug' => $key]) }}" data-method="put">
                <i class="la la-pencil"></i>@lang('Edit')
              </button>

              <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                data-action="{{ route('admin.home-page.intro.counter', ['slug' => $key]) }}"
                data-question="Delete this counter?">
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

<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Counter')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.home-page.intro.counter') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Title')</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
          </div>

          <div class="switch-icon-form">
            <div class="form-group form-icon">
              <label>@lang('Icon')</label>
              <div class="input-group">
                <input type="text" class="form-control iconPicker icon" autocomplete="off" name="icon">
                <span class="input-group-text input-group-addon" data-icon="las la-home" role="iconpicker"></span>
              </div>
            </div>
            <div class="form-group form-image">
              <label>@lang('or, Image')</label>
              <div class="d-flex w-100 justify-content-between">
                <input type="file" name="image" class="mw-50 form-control show-preview me-2"
                  accept=".png, .jpg, .jpeg" />

                <div class="preview-image text-center">
                  <img class="img-fluid rounded" style="max-height: 54px" src="" title="Preview Image" />
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label> @lang('Amount')</label>
            <input type="text" class="form-control" name="amount" value="{{ old('amount') }}" required>
          </div>
          <div class="form-group">
            <label> @lang('Serial')</label>
            <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1"
              required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
        </div>
      </form>
    </div>
  </div>
</div>

<x-confirmation-modal></x-confirmation-modal>
