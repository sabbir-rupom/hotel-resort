@extends('admin.layouts.app')
@section('panel')
  <div class="row mb-3">
    <div class="col-md-8">
      <form action="{{ route('admin.blogs.index') }}">
      </form>
    </div>
    <div class="col-md-4">
      <div class="d-flex justify-content-end">
        <div class="input-group">
          <input type="text" name="search_table" class="form-control bg--white" placeholder="@lang('Search')...">
          <button class="btn btn--primary input-group-text"><i class="fa fa-search"></i></button>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body p-0">
          <div class="table-responsive--sm table-responsive">
            <table class="table table--light style--two custom-data-table">
              <thead>
                <tr>
                  <th>@lang('SL')</th>
                  <th>@lang('Image')</th>
                  <th>@lang('Category')</th>
                  <th>@lang('Title')</th>
                  <th>@lang('Status')</th>
                  <th>@lang('Action')</th>
                </tr>
              </thead>
              <tbody class="list">
                @forelse($blogs as $blog)
                  <tr>
                    <td data-label="@lang('SL')">{{ $loop->iteration }}</td>
                    <td data-label="@lang('Image')">
                      <div class="customer-details d-block">
                        <a href="javascript:void(0)" class="thumb">
                          <img src="{{ getImage($blog->image) }}" alt="@lang('blog image')">
                        </a>
                      </div>
                    </td>
                    <td data-label="@lang('Category')">{{ $blog->blogCategory?->name }}</td>
                    <td data-label="@lang('Title')">{{ $blog->title }}</td>
                    <td data-label="@lang('Status')">
                      @php echo $blog->statusBadge  @endphp
                    </td>
                    <td data-label="@lang('Action')">
                      <div class="button--group">

                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline--primary"><i
                            class="la la-pencil-alt"></i>
                          @lang('Edit')</a>

                        <button class="btn btn-sm btn-outline--danger confirmationBtn"
                          data-action="{{ route('admin.blogs.destroy', $blog) }}" data-method="delete"
                          data-question="@lang('Are you sure to remove this blog?')"><i class="la la-trash"></i> @lang('Remove')</button>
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

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@section('breadcrumb-plugins')
  <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.blogs.create') }}">
    <i class="las la-plus"></i>@lang('Add New ')
  </a>
@endsection
