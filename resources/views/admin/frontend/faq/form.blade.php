<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> @lang('Add Gallery Image')</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <i class="las la-times"></i>
        </button>
      </div>
      <form action="{{ route('admin.faqs.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label> @lang('Language')</label>
            <select class="form-control form-select" name="language" required>
                @php
                    $selected = ($language === 'all') ? defaultLanguage()->code : $language;
                @endphp
              @foreach ($languages as $code => $name)
                <option value="{{ $code }}" {{ $selected == $code ? 'selected' : '' }}>{{ $name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label> @lang('Question')</label>
            <input class="form-control" required name="question" value="{{ old('question') }}" />
          </div>

          <div class="form-group">
            <label> @lang('Answer')</label>
            <textarea class="form-control" name="answer" rows="4" required>{{ old('answer') }}</textarea>
          </div>

          <div class="form-group">
            <label> @lang('Serial')</label>
            <input type="number" class="form-control" name="serial" value="{{ old('serial', 1) }}" min="1"
              required>
            <sub class="text--info">
              @lang('The higher the serial number is, the later the gallery image will be shown')
            </sub>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
        </div>
      </form>
    </div>
  </div>
</div>
