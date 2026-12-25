<div class="table-responsive--md table-responsive">
    <table class="table--light style--two table">
      <thead>
        <tr>
          <th>@lang('S.N')</th>
          <th>@lang('Image')</th>
          <th>@lang('Title')</th>
          <th>@lang('Action')</th>
        </tr>
      </thead>
      <tbody>
        @forelse($facilities as $k => $facility)
          <tr>
            <td>{{ $k+1 }}</td>
            <td data-label="@lang('Icon')">
              @if ($facility->image)
                <img src="{{ getImage($facility->image) }}" alt="Icon Image" class="img-fluid rounded-circle"
                  style="max-height: 45px" />
              @else
                {!! $facility->icon !!}
              @endif
            </td>

            <td data-label="@lang('Title')">
              {{ $facility->title }}
            </td>

            <td data-label="@lang('Action')">
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                  data-resource="{{ json_encode($facility) }}" data-modal_title="@lang('Update Facility')"
                  data-url="{{ route('admin.home-page.facilities.update', $facility) }}" data-method="put">
                  <i class="la la-pencil"></i>@lang('Edit')
                </button>

                <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                  data-action="{{ route('admin.home-page.facilities.destroy', $facility) }}"
                  data-question="Delete this facility?">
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
