<div class="sidebar-wrap">
  <div class="widget search-widget">
    <h4 class="widget-title">@lang('Search Articles')</h4>
    <form action="{{ url('blog') }}" method="GET" class="blog-search-form">
      <input type="hidden" name="category" value="{{ $filter['category'] ?? '' }}">
      <div class="blog-search-input-group">
        <input type="text" name="term" placeholder="@lang('Search by title or keyword...')" value="{{ $filter['term'] ?? '' }}">
        <button type="submit" aria-label="@lang('Search')">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </form>
  </div>

  <div class="widget category-widget">
    <h4 class="widget-title">@lang('Categories')</h4>
    <ul class="blog-category-list">
      <li class="{{ empty($filter['category']) ? 'active' : '' }}">
        <a href="{{ route('blog.index') }}">
          <span>@lang('All Articles')</span>
          <i class="fas fa-chevron-right"></i>
        </a>
      </li>
      @foreach ($categories as $id => $name)
        <li class="{{ isset($filter['category']) && $filter['category'] == $id ? 'active' : '' }}">
          <a href="{{ route('blog.index', ['category' => $id]) }}">
            <span>{{ __($name) }}</span>
            <i class="fas fa-chevron-right"></i>
          </a>
        </li>
      @endforeach
    </ul>
  </div>

  <div class="widget recent-news">
    <h4 class="widget-title">@lang('Latest Posts')</h4>
    <ul class="recent-news-list">
      @php
        $recentBlogs = recentBlogs(5);
      @endphp

      @if ($recentBlogs->count() > 0)
        @foreach ($recentBlogs as $recent)
          <li>
            <a href="{{ route('blog.detail', ['name' => $recent->slug]) }}" class="recent-post-img">
              <img class="lazy" data-src="{{ getImage($recent->image) }}" alt="{{ __($recent->title) }}">
            </a>
            <div class="recent-post-desc">
              <h6>
                <a href="{{ route('blog.detail', ['name' => $recent->slug]) }}">
                  {{ fewWords($recent->title, 48, '...') }}
                </a>
              </h6>
              @if ($recent->published_at)
                <span class="date">
                  <i class="far fa-calendar-alt me-1"></i>{{ $recent->published_at->format('M j, Y') }}
                </span>
              @endif
            </div>
          </li>
        @endforeach
      @endif
    </ul>
  </div>
</div>
