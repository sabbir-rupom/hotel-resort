<section class="home feedback-section-area feedback-section-two section-padding">
  <div class="container a-container">
    <div class="section-title text-center mb-5">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <span class="title-top">{{ __($home->testimonial_section_title ?? 'Guest Reviews') }}</span>
          <h1>{{ __($home->testimonial_section_subtitle ?? 'What Our Guests Say') }}</h1>
        </div>
      </div>
    </div>

    @if ($feedbacks->count() > 0)
      <div class="feedback-slide" id="feedbackSliderTwo">
        @foreach ($feedbacks as $item)
          <div class="single-feedback-box single-feedback-split">
            <div class="row align-items-center g-4">
              <div class="d-none d-md-block col-md-5 text-center">
                <div class="feedback-feature-img">
                  <img class="img-fluid lazy" alt="{{ $item->name }}"
                    data-src="{{ $item->section_image ? getImage($item->section_image) : Vite::asset('resources/images/feedback.jpg') }}" />
                </div>
              </div>
              <div class="col-md-7">
                <div class="feedback-desc">
                  <div class="feedback-quote-badge mb-3">
                    <i class="fas fa-quote-left"></i>
                  </div>
                  <p class="feedback-comment">{{ $item->comment }}</p>
                  <div class="feedback-client-desc d-flex align-items-center gap-3 mt-4">
                    <div class="client-img">
                      <img class="lazy" data-src="{{ getImage($item->profile_image ?? '') }}" alt="{{ $item->name }}">
                    </div>
                    <div class="client-name">
                      <h5>{{ $item->name }}</h5>
                      @if (!empty($item->designation))
                        <span class="client-job">{{ $item->designation }}</span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
