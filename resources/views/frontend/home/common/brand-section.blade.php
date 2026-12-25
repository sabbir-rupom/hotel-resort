@if ($brands->count() > 0)
  <section class="home brand-section-area">
    <div class="container a-container" data-reveal="up">
      <div id="brandsSlideActive" class="brand-slider-wrap">
        @foreach ($brands as $brand)
          <a class="brand-item text-center d-flex align-items-center justify-content-center" href="{{ $brand->url }}"
            target="_blank" rel="noopener noreferrer">
            <img class="lazy" data-src="{{ getImage(getFilePath('brand') . '/' . $brand->image) }}" alt="@lang('Partner brand')">
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endif
