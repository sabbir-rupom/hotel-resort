<section class="home featured-service-area section-padding">

  <div class="container a-container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-7">
        <div class="section-title text-primary text-center">
          <span class="title-top">{{ __($home->service_section_title ?? 'Service Section Title') }}</span>
          <h1 class="my-3">{{ __($home->service_section_subtitle ?? 'Service Section Subtitle') }}</h1>
        </div>
      </div>
    </div>

    <div class="row justify-content-center mt-5">
      @for ($i = 1; $i <= 6; $i++)
        <div class="col-lg-4 col-md-6">
          <div class="single-service-box text-center wow animate__animated animate__fadeInUp" data-wow-duration="1500ms"
            data-wow-delay="{{ 200 * $i }}ms">
            <div class="service-icon">
              <i class="fas fa-headset"></i>
            </div>
            <h4>Sports & Gaming</h4>
            <p>
                Great explorer of the truth the ter-blde human happiness one reject
            </p>
          </div>
        </div>
      @endfor
    </div>

  </div>

</section>
