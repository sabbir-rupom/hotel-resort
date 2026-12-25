<div class="card p-4 pt-3 mb-4">

  <div class="card-body">
    <h5 class="card-title mb-3">Select Language</h5>

    <form action="{{ route('admin.setting.languages.index') }}" class="w-100">
      <div class="hstack gap-3">
        <select class="form-control form-select me-auto" name="code">
          @foreach ($languages as $item)
            <option value="{{ $item->code }}" {{ $item->code === $lang->code ? 'selected' : '' }}>
              {{ $item->name }}
            </option>
          @endforeach
        </select>
        <button style="width: 120px" type="submit" class="btn btn-lg btn--secondary">Change</button>
      </div>
    </form>
  </div>

</div>

<div class="card mb-4 p-4 pt-3">
  <div class="card-body">
    <h5 class="card-title mb-3">Add New Translation</h5>
    <form action="{{ route('admin.setting.translations.store') }}" class="" method="POST">
      @csrf
      <input type="text" class="form-control mb-3" value="{{ old('text_key') }}" name="text_key"
        placeholder="Enter text_key" required />
      @foreach ($languages as $item)
        @php
          $value = old('text_value') ? old('text_key')[$item->code] : '';
        @endphp
        <textarea class="form-control mb-3" name="text_value[{{ $item->code }}]"
          placeholder="Translation for {{ $item->name }}">{!! $value !!}</textarea>
      @endforeach
      <button type="submit" class="btn btn--primary w-100 h-45">@lang('Create')</button>
    </form>
  </div>
</div>

<div class="card p-4 pt-3">

  <div class="card-body">
    <h5 class="card-title mb-3">Remove Translation</h5>

    <form action="{{ route('admin.setting.translations.destroy') }}" class="w-100" method="POST">
      @csrf @method('delete')
      <div class="hstack gap-3">
        <input type="text" class="form-control me-auto" id="autoSizingInput" placeholder="Enter text_key"
          name="text_key">
        <button style="width: 120px" type="submit" class="btn btn-lg btn--danger">Delete</button>
      </div>
    </form>
  </div>

</div>
