<section class="home feedback-section-area section-padding">
  <div class="container a-container">
    <div class="section-title text-center mb-5" data-reveal="up">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <span class="title-top">{{ __($home->testimonial_section_title ?? 'Guest Reviews') }}</span>
          <h1>{{ __($home->testimonial_section_subtitle ?? 'What Our Guests Say') }}</h1>
        </div>
      </div>
    </div>

    @if ($feedbacks->count() > 0)
      <div class="feedback-slide" id="feedbackSliderOne" data-reveal="zoom" data-reveal-delay="140">
        @foreach ($feedbacks as $item)
          <div class="single-feedback-box">
            <div class="feedback-quote-badge">
              <i class="fas fa-quote-left"></i>
            </div>
            <p class="feedback-comment">{{ $item->comment }}</p>
            <div class="feedback-author-meta">
              <h5 class="feedback-author">{{ $item->name }}</h5>
              @if (!empty($item->designation))
                <span class="feedback-role">{{ $item->designation }}</span>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
