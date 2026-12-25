@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body">
      <form action="{{ route('admin.custom-page.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label> @lang('Page Name')</label>
              <input class="form-control" required name="name" value="{{ old('name') }}" />
            </div>

            <div class="form-group mb-3">
              <label>@lang('Status')</label>
              <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger"
                data-bs-toggle="toggle" data-on="@lang('Publish')" data-off="@lang('Private')" checked name="status">
            </div>

            <div class="form-group mb-4">
              <label>@lang('Image') (@lang('Optional'))</label>
              <div class="image-upload">
                <div class="image-upload">
                  <div class="thumb">
                    <div class="avatar-preview">
                      <div class="profilePicPreview" style="background-image: url({{ getImage('') }})">
                      </div>

                    </div>
                    <div class="avatar-edit">
                      <input type="file" class="profilePicUpload" id="pageCoverPicUpload" accept=".png, .jpg, .jpeg"
                        name="image">
                      <label for="pageCoverPicUpload" class="bg--primary">@lang('Browse Image')</label>

                      <small class="mt-2">
                        Supported files: <strong>jpeg, jpg, png</strong>
                        | Will be resized to: <b>1000x700</b> px
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-8">
            <div class="accordion my-3" id="accordionExample">
              @foreach ($languages as $item)
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingPage{{ $item->code }}">
                    <button class="accordion-button {{ $item->is_default ? '' : 'collapsed' }}" type="button"
                      data-bs-toggle="collapse" data-bs-target="#collapsePage{{ $item->code }}"
                      aria-expanded="{{ $item->is_default ? 'true' : 'false' }}"
                      aria-controls="collapsePage{{ $item->code }}">
                      {{ $item->name }} @lang('Form')
                      @if ($item->is_default)
                        (@lang('Default'))
                      @endif
                    </button>
                  </h2>
                  <div id="collapsePage{{ $item->code }}"
                    class="accordion-collapse {{ $item->is_default ? 'collapse show' : '' }}"
                    aria-labelledby="headingPage{{ $item->code }}" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      @include('admin.frontend.custom-page.partials.form', [
                          'lang' => $item->code,
                      ])
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

          </div>
        </div>

        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>

      </form>
    </div>
  </div>
@endsection
