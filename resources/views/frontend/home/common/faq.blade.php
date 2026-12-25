@if ($faqs->count() > 0)
  <section class="home faq-section-area section-padding">
    <div class="container a-container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="feature-left">
            <div class="section-title mb-4">
              <span class="title-top with-border">{{ __($home->faq_section_title ?? 'Frequently Asked Questions') }}</span>
              <h1>{{ __($home->faq_section_subtitle ?? 'Everything You Need to Know') }}</h1>
            </div>

            <div class="feature-accordion accordion" id="faqAccordion">
              @foreach ($faqs as $faq)
                <div class="accordion-item">
                  <h2 class="accordion-header" id="faqHeading{{ $faq->id }}">
                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                      data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}"
                      aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq{{ $faq->id }}">
                      {{ __($faq->question) }}
                    </button>
                  </h2>

                  <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">{!! sanitizeHtml(__($faq->answer)) !!}</div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="faq-image">
            <img class="w-100 lazy" data-src="{{ getImage($home->faq_section_image ?? '') }}" alt="@lang('FAQ Image')" />
          </div>
        </div>
      </div>
    </div>
  </section>
@endif
