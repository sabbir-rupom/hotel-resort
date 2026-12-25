<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"> @lang('Add Social Link')</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i class="las la-times"></i>
          </button>
        </div>
        <form action="{{ route('admin.galleries.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label> @lang('Title')</label>
              <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
              <label> @lang('Summary')</label>
              <textarea name="summary" class="form-control" rows="4">{{ old('summary') }}</textarea>
            </div>

            <div class="status"></div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
          </div>
        </form>
      </div>
    </div>
  </div>
