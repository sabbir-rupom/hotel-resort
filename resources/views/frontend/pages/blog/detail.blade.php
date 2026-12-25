@extends('frontend.layouts.master')

@section('title')
  {{ __($blog->title) }} | @lang('Blog')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __($blog->title) }}" item1="{{ __('Blog') }}"
    item1_url="{{ route('blog.index') }}" item2="{{ fewWords(__($blog->title), 40) }}" />
@endsection

@section('content')
  <section class="blog-page-section section-padding section-bg">
    <div class="container a-container">
      <div class="row g-4 g-xl-5 align-items-start">
        <main class="col-lg-8">
          <article class="single-blog-wrap single-blog-detail">
            @if ($blog->image)
              <div class="post-thumbnail">
                <img src="{{ getImage($blog->image) }}" alt="{{ __($blog->title) }}">
              </div>
            @endif

            <div class="post-desc">
              <ul class="blog-meta">
                <li>
                  <span class="meta-item"><i class="fas fa-user"></i>{{ __($blog->author) }}</span>
                </li>
                @if ($blog->published_at)
                  <li>
                    <span class="meta-item"><i class="far fa-calendar-alt"></i>{{ $blog->published_at->format('M j, Y') }}</span>
                  </li>
                @endif
              </ul>

              <h2 class="detail-title">{{ __($blog->title) }}</h2>

              <div class="blog-content mt-3">
                {!! sanitizeHtml($blog->content) !!}
              </div>
            </div>

            <div class="post-footer">
              <div class="social-share-bar">
                <span class="share-label">
                  <i class="fas fa-share-alt me-2"></i>{{ __('Share Article') }}
                </span>
                <ul class="social-share">
                  <li>
                    <a target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"
                      href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                      <i class="fab fa-facebook-f"></i>
                    </a>
                  </li>
                  <li>
                    <a target="_blank" rel="noopener noreferrer" aria-label="Share on X"
                      href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&amp;url={{ urlencode(url()->current()) }}">
                      <i class="fab fa-twitter"></i>
                    </a>
                  </li>
                  <li>
                    <a target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"
                      href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}&amp;title={{ urlencode($blog->title) }}">
                      <i class="fab fa-linkedin-in"></i>
                    </a>
                  </li>
                  <li>
                    <a target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp"
                      href="https://wa.me/?text={{ urlencode($blog->title . ' ' . url()->current()) }}">
                      <i class="fab fa-whatsapp"></i>
                    </a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="px-4 pb-3" id="disqus_thread"></div>
          </article>
        </main>
        <aside class="col-lg-4">
          @include('frontend.pages.blog.partials.widget-area')
        </aside>
      </div>
    </div>
  </section>
@endsection

@push('script')
  @php echo loadExtension('disqus') @endphp
@endpush
