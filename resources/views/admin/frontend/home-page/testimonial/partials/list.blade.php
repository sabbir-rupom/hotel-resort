<div class="table-responsive--md table-responsive">
    <table class="table--light style--two table">
      <thead>
        <tr>
          <th>@lang('S.N')</th>
          <th>@lang('Name')</th>
          <th>@lang('Feedback')</th>
          <th>@lang('Action')</th>
        </tr>
      </thead>
      <tbody>
        @forelse($testimonials as $k => $testimonial)
          <tr>
            <td>{{ $k+1 }}</td>
            {{-- <td>
                <img src="{{ getImage($testimonial->image) }}" alt="Testimonial Image" class="img-fluid rounded-circle"
                  style="max-height: 45px" />
            </td> --}}

            <td data-label="@lang('Name')">
              {{ $testimonial->name }}
            </td>
            <td data-label="@lang('Feedback')">
              {{ fewWords($testimonial->comment, 50, '...') }}
            </td>

            <td data-label="@lang('Action')">
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn me-2"
                  data-resource="{{ json_encode($testimonial) }}" data-modal_title="@lang('Update Testimonial')"
                  data-url="{{ route('admin.home-page.testimonials.update', $testimonial) }}" data-method="put">
                  <i class="la la-pencil"></i>@lang('Edit')
                </button>

                <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn" data-method="delete"
                  data-action="{{ route('admin.home-page.testimonials.destroy', $testimonial) }}"
                  data-question="Delete this testimonial?">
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
