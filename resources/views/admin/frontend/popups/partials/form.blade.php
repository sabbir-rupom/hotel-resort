@if ($type == 1 || $type == 4 || $type == 5 || $type == 7)
  {{-- Image Part --}}
  <div class="row mb-3">
    <div class="col-md-6">
      <label for="">@lang('Image') ** </label>
      <div class="image-upload">
        <div class="thumb">
          <div class="avatar-preview">
            <div class="profilePicPreview" style="background-image: url({{ getImage($popup->image ?? '') }})">
            </div>

          </div>
          <div class="avatar-edit">
            <input type="file" class="profilePicUpload" id="pageCoverPicUpload" accept=".png, .jpg, .jpeg, .svg"
              name="image">
            <label for="pageCoverPicUpload" class="bg--primary">@lang('Browse Image')</label>

            <small class="mt-2 text-muted">
              Supported files: <strong>JPG, PNG, JPEG, SVG</strong>
            </small>
          </div>
        </div>
      </div>
      @error('image')
        <p class="mb-0 text-danger em">{{ $message }}</p>
      @enderror
    </div>
  </div>
@endif

@if ($type == 2 || $type == 3 || $type == 6)
  {{-- Background Image Part --}}
  <div class="row mb-3">
    <div class="col-md-6">
      <label for="">@lang('Background Image') ** </label>
      <div class="image-upload">
        <div class="thumb">
          <div class="avatar-preview">
            <div class="profilePicPreview" style="background-image: url({{ getImage($popup->image ?? '') }})">
            </div>

          </div>
          <div class="avatar-edit">
            <input type="file" class="profilePicUpload" id="pageCoverPicUpload" accept=".png, .jpg, .jpeg, .svg"
              name="image">
            <label for="pageCoverPicUpload" class="bg--primary">@lang('Browse Image')</label>

            <small class="mt-2 text-muted">
              Supported files: <strong>jpeg, jpg, png, svg</strong>
            </small>
          </div>
        </div>
      </div>

      @error('image')
        <p class="mb-0 text-danger em">{{ $message }}</p>
      @enderror
    </div>
  </div>
@endif

<div class="form-group">
  <label for="">@lang('Popup Name') **</label>
  <input type="text" class="form-control" name="name" value="{{ $popup->name ?? old('name') }}"
    placeholder="Enter Name">
  <p class="text-muted mb-0">This will not be shown in the popup in Website, it will help you to indentify
    the popup in Admin Panel.</p>

  @error('name')
    <p class="mb-0 text-danger em">{{ $message }}</p>
  @enderror
</div>


@if ($type == 2 || $type == 3 || $type == 4 || $type == 5 || $type == 6 || $type == 7)
  <div class="row">
    <div class="col-lg-12">
      <div class="form-group">
        <label for="">@lang('Title') </label>
        <input type="text" class="form-control" name="title" value="{{ $popup->title ?? old('title') }}"
          placeholder="Enter Title">

        @error('title')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
    <div class="col-lg-12">
      <div class="form-group">
        <label for="">@lang('Text Content') </label>
        <textarea class="form-control" name="text_content" cols="30" rows="3" placeholder="Enter Text">{{ $popup->text_content ?? old('text_content') }}</textarea>

        @error('text')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
  </div>
@endif

@if ($type == 6 || $type == 7)
  <div class="row">
    <div class="col-lg-6">
      <div class="form-group">
        <label for="">@lang('End Date') **</label>
        <input type="text" class="form-control datepicker-here" name="end_date" data-default="{{ \Carbon\Carbon::parse($popup->end_date ?? date('Y-m-d'))->format('d-m-Y') }}"
          placeholder="Enter End Date" readonly autocomplete="off">

        @error('end_date')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
    <div class="col-lg-6">
      <div class="form-group">
        <label for="">End Time **</label>
        <input type="time" class="form-control" name="end_time"
          value="{{ $popup->end_time ?? old('end_time', '10:00:00') }}" placeholder="Enter End Time" readonly
          autocomplete="off" step="900">

        @error('end_time')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
  </div>
@endif

@if ($type == 2 || $type == 3)
  <div class="row">
    <div class="col-lg-6">
      <div class="form-group">
        <label>Background Color Code **</label>
        <div class="input-group">
          <span class="input-group-text border-0 p-0">
            <input type='text' class="form-control colorPicker" value="{{ $popup->background_color ?? old('background_color', '451d53') }}" />
          </span>
          <input type="text" class="form-control colorCode" name="background_color" required
            value="{{ $popup->background_color ?? old('background_color', '451d53') }}" />
        </div>
        @error('background_color')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
    <div class="col-lg-6">
      <div class="form-group">
        <label for="">Background Color Opacity **</label>
        <input type="number" class="form-control" name="background_opacity"
          value="{{ $popup->background_opacity ?? old('background_opacity', 0.5) }}" step="any"
          placeholder="Enter Opacity Value">

        @error('background_opacity')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
        <ul class="text-muted mt-2 allow-list-type">
          <li>Value must be between 0 to 1</li>
          <li>The more the opacity value is, the less the transparency level will be.</li>
        </ul>
      </div>
    </div>
  </div>
@endif

@if ($type == 7)
  <div class="row">
    <div class="col-lg-12">
      <div class="form-group">
        <label>Background Color Code **</label>
        <div class="input-group">
          <span class="input-group-text border-0 p-0">
            <input type='text' class="form-control colorPicker"
              value="{{ $popup->background_color ?? old('background_color', '451d53') }}" />
          </span>
          <input type="text" class="form-control colorCode" name="background_color" required
            value="{{ $popup->background_color ?? old('background_color', '451d53') }}" />
        </div>

        @error('background_color')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
  </div>
@endif

@if ($type == 2 || $type == 3 || $type == 4 || $type == 5 || $type == 6 || $type == 7)
  <div class="row">
    <div class="col-lg-6">
      <div class="form-group">
        <label for="">Button Text </label>
        <input type="text" class="form-control" name="button_text"
          value="{{ $popup->button_text ?? old('button_text') }}" placeholder="Enter Button Text">

        @error('button_text')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
    <div class="col-lg-6">
      <div class="form-group">
        <label for="">Button Color </label>
        <div class="input-group">
          <span class="input-group-text border-0 p-0">
            <input type='text' class="form-control colorPicker"
              value="{{ $popup->button_color ?? old('button_color', '451d53') }}" />
          </span>
          <input type="text" class="form-control colorCode" name="button_color" required
            value="{{ $popup->button_color ?? old('button_color', '451d53') }}" />
        </div>

        @error('button_color')
          <p class="mb-0 text-danger em">{{ $message }}</p>
        @enderror
      </div>
    </div>
  </div>
@endif

@if ($type == 2 || $type == 4 || $type == 6 || $type == 7)
  <div class="form-group">
    <label for="">Button URL </label>
    <input type="text" class="form-control" name="button_url"
      value="{{ $popup->button_url ?? old('button_url') }}" placeholder="Enter Button URL">

    @error('button_url')
      <p class="mb-0 text-danger em">{{ $message }}</p>
    @enderror
  </div>
@endif

<div class="form-group">
  <label for="">Delay (miliseconds) **</label>
  <input type="number" class="form-control" name="delay" value="{{ $popup->delay ?? old('delay') }}" placeholder="Enter Number">

  @error('delay')
    <p class="mb-0 text-danger em">{{ $message }}</p>
  @enderror
  <p class="text-muted mb-0">This will decide the delay time to show the popup</p>
</div>

<div class="form-group">
  <label for="">Serial Number **</label>
  <input type="number" class="form-control ltr" name="serial" value="{{ $popup->serial ?? old('serial') }}" placeholder="Enter Serial Number">

  @error('serial')
    <p class="mb-0 text-danger em">{{ $message }}</p>
  @enderror
  <ul class="allow-list-type mt-2">
    <li class="text-muted mb-0">If there are <strong class="text-primary">Multiple Active Popups</strong>,
      then
      the popups will be shown in the website according to <strong class="text-primary">Serial Number</strong>
    </li>
    <li class="text-muted">The higher the serial number, the later the popups will be visible in Website</li>
  </ul>
</div>
