@if ($blogs->count() > 0)
  <section class="home blog-area section-bg section-padding">
    <div class="container a-container">
      <div class="row align-items-end justify-content-between g-3 mb-5">
        <div class="col-lg-7">
          <x-frontend.section-header
            :eyebrow="__('Latest Stories')"
            :title="__('Take a Look at Our Resort Journal')"
            align="left"
            :withBorder="true"
            class="mb-0"
          />
        </div>
        <div class="col-lg-5 text-lg-end">
          <a href="{{ route('blog.index') }}" class="btn btn-primary btn-filled">
            <span>@lang('View All Articles')</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="row g-4">
        @foreach ($blogs as $blog)
          <div class="col-lg-4 col-md-6">
            <article class="single-latest-blog h-100 d-flex flex-column wow animate__animated animate__fadeInUp"
              data-wow-duration="800ms" data-wow-delay="{{ 120 * $loop->iteration }}ms">
              <a href="{{ route('blog.detail', $blog->slug) }}" class="blog-img d-block">
                <img class="lazy" data-src="{{ getImage($blog->image) }}" alt="{{ __($blog->title) }}">
              </a>
              <div class="blog-desc flex-grow-1 d-flex flex-column">
                @if ($blog->published_at)
                  <span class="post-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ $blog->published_at->format('j M, Y') }}
                  </span>
                @endif
                <h5 class="blog-title">
                  <a href="{{ route('blog.detail', $blog->slug) }}">{{ __($blog->title) }}</a>
                </h5>
                <p class="blog-summary flex-grow-1">
                  {{ fewWords(strip_tags((string) $blog->summary), 105) }}
                </p>
                <a href="{{ route('blog.detail', $blog->slug) }}" class="read-more">
                  <span>@lang('Read More')</span>
                  <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
