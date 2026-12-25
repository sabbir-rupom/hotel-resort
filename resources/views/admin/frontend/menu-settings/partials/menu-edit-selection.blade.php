<div class="form-control mb-4">
  <form action="{{ route('admin.frontend.menu-settings') }}" class="row row-cols-lg-auto p-3 align-items-center">
    <div class="col-12">
      <label>@lang('Language')</label>
    </div>
    <div class="col-12">
      <select class="form-select" name="language" required>
        @foreach (allLanguage() as $code => $lang)
          <option value="{{ $code }}" {{ $currentMenu && $currentMenu->language == $code ? 'selected' : '' }}>
            {{ $lang }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-12">
      <button type="submit" class="btn btn-primary mt-3 mt-md-0 w-100 w-md-auto">@lang('Select')</button>
    </div>
  </form>
</div>
