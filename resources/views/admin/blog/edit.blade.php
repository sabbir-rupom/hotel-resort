@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body">
      <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label>@lang('Blog Category')</label>
              <select class="form-control form-select" name="category" required>
                @foreach ($categories as $id => $value)
                  <option {{ $blog->blog_category_id == $id ? 'selected' : '' }} value="{{ $id }}">
                    {{ $value }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group mb-3">
              <label>@lang('Image')</label>
              <div class="image-upload">
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview" style="background-image: url({{ getImage($blog->image) }})">
                      </div>

                    </div>
                    <div class="avatar-edit">
                      <input type="file" class="profilePicUpload" id="blogPicUpload" accept=".png, .jpg, .jpeg"
                        name="image">
                      <label for="blogPicUpload" class="bg--primary">@lang('Browse Image')</label>

                      <small class="mt-2">
                        Supported files: <strong>jpeg, jpg, png</strong>
                        | Will be resized to: <b>1000x700</b> px
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>@lang('Status')</label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Publish')" data-off="@lang('Private')" {!! $blog->status > 0 ? 'checked' : '' !!}
                name="status">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label>@lang('Title')</label>
              <input type="text" class="form-control" name="title" required value="{{ $blog->title }}">
            </div>
            <div class="form-group">
              <label>@lang('Summary')</label>
              <textarea rows="3" class="form-control" name="summary" required>{{ $blog->summary }}</textarea>
            </div>
            <div class="form-group">
              <label>@lang('Description')</label>
              <textarea rows="10" class="form-control nicEdit" name="content">{{ $blog->content }}</textarea>
            </div>
            <div class="form-group">
              <label>@lang('Keywords')</label>
              <select name="keywords[]" class="form-control select2-auto-tokenize" multiple="multiple"
                data-values='{!! json_encode($blog->keywords) !!}'></select>
              <small class="text-facebook ml-2 mt-2">@lang('Separate multiple keywords by') <code>,</code>(@lang('comma'))
                @lang('or')
                <code>@lang('enter')</code> @lang('key')</small>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-lg btn--primary w-100 py-3">@lang('Submit')</button>

      </form>
    </div>
  </div>
@endsection

@push('script')
  <script>
    (function($) {
      var keyword = $('select[name="keywords[]"]');

      if (keyword.data('values')) {
        keyword.html('');

        let options = '';

        let dataArray = keyword.data('values');

        $.each(dataArray, function(index, value) {
          options += `<option value="${value}" selected>${value}</option>`
        });

        keyword.append(options);
        keyword.select2({
        //   dropdownParent: $('.general-info'),
          tags: true,
          tokenSeparators: [',']
        });
      }

    })(jQuery)
  </script>
@endpush
