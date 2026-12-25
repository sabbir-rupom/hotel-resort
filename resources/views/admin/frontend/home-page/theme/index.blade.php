@extends('admin.layouts.app')
@section('panel')
  <div class="card">
    <div class="card-body p-4">
      <form action="" method="POST">
        @csrf
        <input type="hidden" name="theme" value="one" />

        <div class="row">
          <div class="col-lg-6 offset-lg-3">
            <div class="mb-3">
              <label>@lang('Theme Version Type') <sup class="text-danger">*</sup></label>
              <select class="form-control form-select mt-1" name="version" required>
                @foreach ($versions as $item)
                  <option value="{{ $item }}" {{ (homeSetting('theme_version') ?: 'static') === $item ? 'selected' : '' }}>
                    {{ ucwords($item) }}
                  </option>
                @endforeach
              </select>
            </div>

            <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Update')</button>
          </div>
        </div>

      </form>
    </div>
  </div>
@endsection
