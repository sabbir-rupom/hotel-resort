@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body">
      <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label>@lang('Blog Category')</label>
              <select class="form-control form-select" name="category" required>
                @foreach ($categories as $id => $value)
                  <option {{ $id <= 1 ? 'selected' : '' }} value="{{ $id }}">{{ $value }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group mb-3">
              <label>@lang('Image')</label>
              <div class="image-upload">
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview" style="background-image: url({{ getImage('') }})">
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
                data-bs-toggle="toggle" data-on="@lang('Publish')" data-off="@lang('Private')" checked name="status">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label>@lang('Title')</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="form-group">
              <label>@lang('Summary')</label>
              <textarea rows="3" class="form-control" name="summary" required></textarea>
            </div>
            <div class="form-group">
              <label>@lang('Description')</label>
              <textarea rows="10" class="form-control nicEdit" name="content"></textarea>
            </div>
            <div class="form-group">
              <label>@lang('Keywords')</label>
              <select name="keywords[]" class="form-control select2-auto-tokenize" multiple="multiple"></select>
              <small class="text-facebook ml-2 mt-2">@lang('Separate multiple keywords by') <code>,</code>(@lang('comma'))
                @lang('or')
                <code>@lang('enter')</code> @lang('key')</small>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>

      </form>
    </div>
  @endsection
