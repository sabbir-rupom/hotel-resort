<form action="{{ route('admin.home-page.section.testimonial') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label> @lang('Section Title')</label>
      <input type="text" class="form-control" name="testimonial_section_title"
        value="{{ homeSetting('testimonial_section_title') }}" required />
    </div>
    <div class="form-group">
      <label> @lang('Section Subtitle')</label>
      <input type="text" class="form-control" name="testimonial_section_subtitle"
        value="{{ homeSetting('testimonial_section_subtitle') }}" required />
    </div>

    <button type="submit" class="btn btn--primary w-100 py-3 px-5 fs-5 mt-2">@lang('Save')</button>
    </div>

  </form>
