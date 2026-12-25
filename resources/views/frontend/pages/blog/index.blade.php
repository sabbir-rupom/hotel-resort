@extends('frontend.layouts.master')

@section('title')
  @lang('Blog')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __('Resort Journal') }}" item1="{{ __('Blog') }}" />
@endsection

@section('content')
  <section class="blog-page-section section-padding section-bg">
    <div class="container a-container">
      <div class="row g-4 g-xl-5 align-items-start">
        <main class="col-lg-8">
          @forelse ($blogs as $blog)
            <article class="single-blog-wrap">
              @if ($blog->image)
                <a href="{{ url('blog/' . $blog->slug) }}" class="post-thumbnail d-block">
                  <img class="lazy" data-src="{{ getImage($blog->image) }}" alt="{{ __($blog->title) }}">
                </a>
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

                <h3>
                  <a href="{{ url('blog/' . $blog->slug) }}">{{ __($blog->title) }}</a>
                </h3>

                @if (!empty($blog->summary))
                  <p class="blog-excerpt">{{ fewWords(strip_tags((string) $blog->summary), 180) }}</p>
                @endif

                <a href="{{ url('blog/' . $blog->slug) }}" class="btn btn-primary btn-filled mt-3">
                  <span>@lang('Read Article')</span>
                  <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </article>
          @empty
            <x-frontend.empty-state
              icon="fas fa-newspaper"
              :title="__('No Blog Articles Available')"
              :message="__('Try clearing your search or selecting a different category.')"
              :actionText="__('View All Articles')"
              :actionUrl="route('blog.index')"
            />
          @endforelse

          @if ($blogs->hasPages())
            <div class="mt-4 pagination-wrap d-flex justify-content-center">
              {{ paginateLinks($blogs) }}
            </div>
          @endif
        </main>
        <aside class="col-lg-4">
          @include('frontend.pages.blog.partials.widget-area')
        </aside>
      </div>
    </div>
  </section>
@endsection
