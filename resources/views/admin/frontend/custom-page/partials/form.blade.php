@php
  $pageContent = $pageContent ?? false;
@endphp

<div class="form-group">
  <label>@lang('Title') **</label>
  <input type="text" class="form-control" name="title[{{ $lang }}]"
    value="{{ $pageContent ? $pageContent->title : old("title[$lang]") }}" />
</div>

<div class="form-group">
  <label>@lang('Body') **</label>
  <textarea rows="10" class="form-control nicEdit" name="body[{{ $lang }}]">{!! $pageContent ? $pageContent->body : old("body[$lang]") !!}</textarea>
</div>

<div class="form-group">
  <label>@lang('Meta Description')</label>
  <textarea rows="3" class="form-control" name="meta_description[{{ $lang }}]">{{ $pageContent ? $pageContent->meta_description : old("meta_description[$lang]") }}</textarea>
</div>

<div class="form-group">
  <label>@lang('Meta Keywords')</label>
  <select name="meta_keywords[{{ $lang }}][]" class="form-control select2-auto-tokenize" multiple="multiple"
    data-values='{!! $pageContent ? json_encode($pageContent->meta_keywords) : null !!}'></select>
  <small class="ml-2 mt-2">@lang('Separate multiple keywords by') <code>,</code>(@lang('comma'))
    @lang('or')
    <code>@lang('enter')</code> @lang('key')</small>
</div>

@push('script')
  <script>
    (function($) {
      var keyword = $('select.select2-auto-tokenize');

      if (keyword.data('values')) {
        keyword.html('');

        let options = '';

        let dataArray = keyword.data('values');

        $.each(dataArray, function(index, value) {
          options += `<option value="${value}" selected>${value}</option>`
        });

        keyword.append(options);
        keyword.select2({
          tags: true,
          tokenSeparators: [',']
        });
      }

    })(jQuery)
  </script>
@endpush
