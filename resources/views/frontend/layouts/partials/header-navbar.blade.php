@php
  $safeTarget = fn ($t) => in_array($t, ['blank', '_blank'], true) ? '_blank' : '_self';
  $safeUrl = fn ($u) => preg_match('/^\s*javascript:/i', (string) $u) ? '#' : (string) $u;
@endphp

<div class="header-menu-area">
  <div class="container a-container">
    <div class="navbar-shell">
      <div class="logo">
        @php
          $navLogoRel = getFilePath('logoIcon') . '/logo.png';
          $navLogoAbs = public_path($navLogoRel);
          $navLogoVersion = is_file($navLogoAbs) ? '?v=' . filemtime($navLogoAbs) : '';
        @endphp
        <a href="{{ route('home') }}" class="brand-logo-link" aria-label="{{ $general->site_name ?? 'Home' }}">
          <img src="{{ getImage($navLogoRel) . $navLogoVersion }}" alt="{{ $general->site_name ?? 'Website logo' }}">
        </a>
      </div>

      <div class="menu-right-area">
        <nav class="main-menu navbar navbar-expand-lg">
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav list-inline">
              @foreach (menuItems() as $link)
                @if (!isset($link['submenu']) || !$link['submenu'])
                  <li>
                    <a href="{{ $safeUrl($link['url']) }}" target="{{ $safeTarget($link['target'] ?? 'self') }}">
                      {{ $link['text'] }}
                    </a>
                  </li>
                @else
                  <li class="have-submenu">
                    <a href="{{ $safeUrl($link['url']) }}" target="{{ $safeTarget($link['target'] ?? 'self') }}">
                      <span>{{ $link['text'] }}</span>
                      <i class="fas fa-chevron-down submenu-caret"></i>
                    </a>

                    <ul class="submenu">
                      @foreach ($link['submenu'] as $level2)
                        @if (!empty($level2['submenu']) && count($level2['submenu']) > 0)
                          <li class="have-submenu">
                            <a class="d-flex justify-content-between align-items-center" href="{{ $safeUrl($level2['url']) }}"
                              target="{{ $safeTarget($level2['target'] ?? 'self') }}">
                              <span>{{ $level2['text'] }}</span>
                              <i class="fas fa-chevron-right submenu-caret-right"></i>
                            </a>
                            <ul class="submenu">
                              @foreach ($level2['submenu'] as $level3)
                                <li>
                                  <a href="{{ $safeUrl($level3['url']) }}"
                                    target="{{ $safeTarget($level3['target'] ?? 'self') }}">{{ $level3['text'] }}</a>
                                </li>
                              @endforeach
                            </ul>
                          </li>
                        @else
                          <li>
                            <a href="{{ $safeUrl($level2['url']) }}" target="{{ $safeTarget($level2['target'] ?? 'self') }}">
                              {{ $level2['text'] }}
                            </a>
                          </li>
                        @endif
                      @endforeach
                    </ul>
                  </li>
                @endif
              @endforeach
            </ul>
          </div>
        </nav>

        <div class="nav-actions">
          <div class="lang-select">
            <span class="lang-icon" aria-hidden="true">
              <i class="fas fa-globe"></i>
            </span>

            <div class="lang-option">
              <form action="{{ route('lang') }}" method="GET">
                <select class="nice-select" name="language" aria-label="@lang('Language')" onchange="this.form.submit()">
                  @foreach (allLanguage() as $code => $language)
                    <option value="{{ $code }}" {{ $code == currentLang() ? 'selected' : '' }}>
                      {{ $language }}
                    </option>
                  @endforeach
                </select>
              </form>
            </div>
          </div>

          <a href="{{ route('room.index') }}" class="btn btn-primary btn-nav-cta d-none d-xl-inline-flex">
            <span>@lang('Book Now')</span>
            <i class="fas fa-arrow-right"></i>
          </a>

          <button class="navbar-toggler d-inline-flex d-lg-none" type="button" data-bs-toggle="collapse"
            aria-controls="navbarNav" aria-expanded="false" aria-label="@lang('Toggle navigation')">
            <i class="fas fa-bars"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="mobile-menu d-lg-none">
  <ul class="mobile-nav">
    @foreach (menuItems() as $link)
      @if (!isset($link['submenu']) || !$link['submenu'])
        <li>
          <a href="{{ $safeUrl($link['url']) }}" target="{{ $safeTarget($link['target'] ?? 'self') }}">{{ $link['text'] }}</a>
        </li>
      @else
        <li class="have-submenu">
          <a href="{{ $safeUrl($link['url']) }}" target="{{ $safeTarget($link['target'] ?? 'self') }}">
            <span>{{ $link['text'] }}</span>
            <span class="float-end mobile-toggle-icon">
              <i class="fas fa-plus"></i>
            </span>
          </a>

          <ul class="submenu">
            @foreach ($link['submenu'] as $level2)
              @if (!empty($level2['submenu']) && count($level2['submenu']) > 0)
                <li class="have-submenu">
                  <a href="{{ $safeUrl($level2['url']) }}" target="{{ $safeTarget($level2['target'] ?? 'self') }}">
                    <span>{{ $level2['text'] }}</span>
                    <span class="float-end mobile-toggle-icon">
                      <i class="fas fa-plus"></i>
                    </span>
                  </a>
                  <ul class="submenu">
                    @foreach ($level2['submenu'] as $level3)
                      <li>
                        <a href="{{ $safeUrl($level3['url']) }}"
                          target="{{ $safeTarget($level3['target'] ?? 'self') }}">{{ $level3['text'] }}</a>
                      </li>
                    @endforeach
                  </ul>
                </li>
              @else
                <li>
                  <a href="{{ $safeUrl($level2['url']) }}" target="{{ $safeTarget($level2['target'] ?? 'self') }}">
                    {{ $level2['text'] }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>
        </li>
      @endif
    @endforeach
  </ul>
  <div class="mobile-menu-cta">
    <a href="{{ route('room.index') }}" class="btn btn-primary w-100">
      @lang('Explore Rooms') <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</div>
