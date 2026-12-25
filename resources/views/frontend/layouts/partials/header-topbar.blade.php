<div class="header-top-area">
  <div class="container a-container">
    <div class="topbar-inner">
      <ul class="top-contact-info list-inline d-none d-md-flex">
        @if (!empty($general->company_address))
          <li>
            <i class="fas fa-map-marker-alt"></i>
            <span>{{ $general->company_address }}</span>
          </li>
        @endif

        @if (!empty($general->support_contact))
          <li>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $general->support_contact) }}">
              <i class="fas fa-phone-alt"></i>
              <span>{{ $general->support_contact }}</span>
            </a>
          </li>
        @endif

        @if (!empty($general->support_email))
          <li class="d-none d-xl-inline-flex">
            <a href="mailto:{{ $general->support_email }}">
              <i class="fas fa-envelope"></i>
              <span>{{ $general->support_email }}</span>
            </a>
          </li>
        @endif
      </ul>

      <div class="topbar-right">
        <ul class="top-menu list-inline">
          @auth
            <li>
              <a class="topbar-auth-link" href="{{ route('user.home') }}">
                <i class="fas fa-user-circle"></i> @lang('Dashboard')
              </a>
            </li>
            <li>
              <a class="topbar-auth-link" href="{{ route('user.logout') }}">
                <i class="fas fa-sign-out-alt"></i> @lang('Logout')
              </a>
            </li>
          @elseif (auth('admin')->check())
            <li>
              <a class="topbar-auth-link" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-user-cog"></i> @lang('Dashboard')
              </a>
            </li>
            <li>
              <a class="topbar-auth-link" href="{{ route('admin.logout') }}">
                <i class="fas fa-sign-out-alt"></i> @lang('Logout')
              </a>
            </li>
          @else
            <li>
              <a class="topbar-auth-link" href="{{ route('user.login') }}">
                <i class="fas fa-sign-in-alt"></i> @lang('Login')
              </a>
            </li>
            @if (isTrue(getSetting('registration')))
              <li>
                <a class="topbar-auth-link topbar-auth-highlight" href="{{ route('user.register') }}">
                  <i class="fas fa-user-plus"></i> @lang('Registration')
                </a>
              </li>
            @endif
          @endauth
        </ul>

        @if ($socialLinks->count() > 0)
          <ul class="top-social-icon list-inline d-none d-md-flex">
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
  </div>
</div>
