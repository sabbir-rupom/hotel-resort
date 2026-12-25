@extends('admin.layouts.app')
@section('panel')
  <div class="row">
    <div class="col-lg-12">
      <div class="card b-radius--10">
        <div class="card-body">
          <div class="row gy-2 gx-3 align-items-center mb-4">
            <div class="col-auto">
              <label for="selectLanguage" class="fw-bold">Select Language</label>
            </div>
            <div class="col-auto">
              <select id="selectLanguage" class="form-select">
                <option value="en" {{ $language === 'en' ? 'selected' : '' }}>English</option>
              </select>
            </div>
          </div>

          <form action="{{ route('admin.frontend.footer.quick-links.update', ['menu' => $menuId]) }}" method="POST">
            @csrf @method('put')
            <div class="table-responsive--md table-responsive">
              <table class="table--light style--two table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>@lang('Title')</th>
                    <th>@lang('URL')</th>
                    <th>@lang('Serial')</th>
                    <th>@lang('Action')</th>
                  </tr>
                </thead>
                <tbody>
                  @if ($quickLinks)
                    @forelse($quickLinks as $k => $item)
                      <tr>
                        <td>{{ $k + 1 }}</td>
                        <td>
                          <input type="text" name="quick_link[{{ $k }}][title]" value="{{ $item['title'] }}"
                            class="form-control" required />
                        </td>
                        <td>
                          <input type="url" name="quick_link[{{ $k }}][url]" value="{{ $item['url'] }}"
                            class="form-control" required />
                        </td>

                        <td>
                          <input type="number" name="quick_link[{{ $k }}][serial]"
                            value="{{ $item['serial'] }}" class="form-control" />
                        </td>
                        <td data-label="@lang('Action')">
                          <button type="button" class="btn btn-sm btn-outline--danger delete-row">
                            <i class="la la-times"></i>@lang('Delete')
                          </button>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                      </tr>
                    @endforelse
                  @endif

                </tbody>
              </table>
            </div>
            @if ($quickLinks)
              <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">Update</button>
              </div>
            @endif
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModal" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Quick Link</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('admin.frontend.footer.quick-links.add') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label>Title</label>
              <input type="text" class="form-control" name="title" value="{{ old('title') }}" required />
            </div>
            <div class="form-group">
              <label>URL</label>
              <input type="url" class="form-control" name="url" value="{{ old('url') }}" required />
            </div>
            <div class="form-group">
              <label>Serial Number</label>
              <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1" />
            </div>
          </div>
          <div class="modal-footer justify-content-center">
            <input type="hidden" name="language" value="en" />
            <button type="submit" class="btn btn-primary">Add Link</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('breadcrumb-plugins')
  <button type="button" class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#formModal">
    <i class="las la-plus"></i>@lang('Add')
  </button>
@endsection

@push('script')
  <script>
    $(function() {
      $('tr .delete-row').on('click', function() {
        $(this).closest('tr').remove();
      });

      $('#selectLanguage').on('change', () => {
        let refreshUrl = "{{ route('admin.frontend.footer.quick-links', ['language' => '']) }}";
        window.location.href = refreshUrl + $(this).val();
      });
    });
  </script>
@endpush
