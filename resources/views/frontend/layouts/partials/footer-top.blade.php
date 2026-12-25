<div class="footer-top">
  <div class="row g-4 g-lg-5">
    <div class="col-lg-4 col-md-6" data-reveal="up">
      <div class="widget site-info-widget">
        <div class="footer-logo">
          @php
            $footerLogoPath = !empty($general->footer_logo)
                ? $general->footer_logo
                : getFilePath('logoIcon') . '/logo_dark.png';
            $footerLogoAbs = public_path($footerLogoPath);
            $footerLogoVersion = is_file($footerLogoAbs) ? '?v=' . filemtime($footerLogoAbs) : '';
          @endphp
          <a href="{{ route('home') }}" aria-label="{{ $general->site_name ?? 'Home' }}">
            <img src="{{ getImage($footerLogoPath) . $footerLogoVersion }}" alt="{{ $general->site_name ?? 'Footer Logo' }}">
          </a>
        </div>

        @if (!empty($general->footer_about))
          <p class="footer-about-text">
            {{ $general->footer_about }}
          </p>
        @endif

        <ul class="footer-contact-list">
          @if (!empty($general->company_address))
            <li>
              <i class="fas fa-map-marker-alt"></i>
              <span>{{ $general->company_address }}</span>
            </li>
          @endif
          @if (!empty($general->support_contact))
            <li>
              <i class="fas fa-phone-alt"></i>
              <a href="tel:{{ preg_replace('/[^0-9+]/', '', $general->support_contact) }}">{{ $general->support_contact }}</a>
            </li>
          @endif
          @if (!empty($general->support_email))
            <li>
              <i class="fas fa-envelope"></i>
              <a href="mailto:{{ $general->support_email }}">{{ $general->support_email }}</a>
            </li>
          @endif
        </ul>

        @if ($socialLinks->count() > 0)
          <ul class="social-icons">
            @foreach ($socialLinks as $link)
              <li>
                <a target="_blank" rel="noopener noreferrer" href="{{ $link->url }}" aria-label="Social link">
                  {!! sanitizeHtml($link->icon_html) !!}
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-reveal="up" data-reveal-delay="110">
      <div class="widget nav-widget">
        <h4 class="widget-title">@lang('Quick Links')</h4>
        @if (count($quickLinks) > 0)
          <ul class="footer-quick-links">
            @foreach ($quickLinks as $item)
              <li>
                <a href="{{ $item['url'] }}">
                  <i class="fas fa-chevron-right"></i>
                  <span>{{ __($item['title']) }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        @else
          <ul class="footer-quick-links">
            <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i><span>@lang('Home')</span></a></li>
            <li><a href="{{ route('room.index') }}"><i class="fas fa-chevron-right"></i><span>@lang('Rooms & Suites')</span></a></li>
            <li><a href="{{ route('blog.index') }}"><i class="fas fa-chevron-right"></i><span>@lang('Journal')</span></a></li>
            <li><a href="{{ url('/contact') }}"><i class="fas fa-chevron-right"></i><span>@lang('Contact Us')</span></a></li>
          </ul>
        @endif
      </div>
    </div>

    <div class="col-lg-4 col-md-12" data-reveal="up" data-reveal-delay="220">
      <div class="widget recent-post-widget">
        <h4 class="widget-title">@lang('Recent Stories')</h4>
        @php $latestFooterBlogs = recentBlogs(); @endphp
        @if ($latestFooterBlogs->count() > 0)
          <ul class="recent-post-list">
            @foreach ($latestFooterBlogs as $blog)
              <li>
                <a href="{{ route('blog.detail', $blog->slug) }}" class="recent-post-link">
                  <span class="post-title">{{ __($blog->title) }}</span>
                  @if ($blog->published_at)
                    <span class="post-date">
                      <i class="far fa-calendar-alt"></i>
                      {{ $blog->published_at->format('j M, Y') }}
                    </span>
                  @endif
                </a>
              </li>
            @endforeach
          </ul>
        @else
          <p class="footer-empty-note">@lang('Stay tuned for travel guides, resort updates, and seasonal offers.')</p>
        @endif
      </div>
    </div>
  </div>
</div>
