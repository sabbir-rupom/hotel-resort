<div class="sidebar bg--dark"">
  <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
  <div class="sidebar__inner">
    <div class="sidebar__logo">
      <a href="{{ route('home') }}" class="sidebar__main-logo"><img
          src="{{ getImage(getFilePath('logoIcon') . '/logo_dark.png') }}" alt="@lang('image')"></a>
    </div>

    <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
      <ul class="sidebar__menu">
        <li class="sidebar-menu-item {{ menuActive('admin.dashboard') }}">
          <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="menu-icon las la-home"></i>
            <span class="menu-title">@lang('Dashboard')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.receptionist.all') }}">
          <a href="{{ route('admin.receptionist.all') }}" class="nav-link">
            <i class="menu-icon las la-user"></i>
            <span class="menu-title">@lang('Receptionists')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.users*', 3) }}">
            <i class="menu-icon las la-users"></i>
            <span class="menu-title">@lang('Manage Users')</span>
            @if ($bannedUsersCount > 0 || $emailUnverifiedUsersCount > 0 || $mobileUnverifiedUsersCount > 0)
              <span class="menu-badge pill bg--danger ms-auto">
                <i class="fa fa-exclamation"></i>
              </span>
            @endif
          </a>

          <div class="sidebar-submenu {{ menuActive('admin.users*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.users.active') }}">
                <a href="{{ route('admin.users.active') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Active Users')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.users.banned') }}">
                <a href="{{ route('admin.users.banned') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Banned Users')</span>
                  @if ($bannedUsersCount)
                    <span class="menu-badge pill bg--danger ms-auto">{{ $bannedUsersCount }}</span>
                  @endif
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.users.email.unverified') }}">
                <a href="{{ route('admin.users.email.unverified') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Email Unverified')</span>

                  @if ($emailUnverifiedUsersCount)
                    <span class="menu-badge pill bg--danger ms-auto">{{ $emailUnverifiedUsersCount }}</span>
                  @endif
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.users.mobile.unverified') }}">
                <a href="{{ route('admin.users.mobile.unverified') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Mobile Unverified')</span>
                  @if ($mobileUnverifiedUsersCount)
                    <span class="menu-badge pill bg--danger ms-auto">{{ $mobileUnverifiedUsersCount }}</span>
                  @endif
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.users.all') }}">
                <a href="{{ route('admin.users.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('All Users')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.users.notification.all') }}">
                <a href="{{ route('admin.users.notification.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Notification to All')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!-- Manage Hotel -->
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.hotel*', 3) }}">
            <i class="menu-icon las la-city"></i>
            <span class="menu-title">@lang('Manage Hotel')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.hotel*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.hotel.amenity.all') }}">
                <a href="{{ route('admin.hotel.amenity.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Amenities')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.hotel.complement.all') }}">
                <a href="{{ route('admin.hotel.complement.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Complements')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.hotel.bed.all') }}">
                <a href="{{ route('admin.hotel.bed.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Bed Types')</span>
                </a>
              </li>


              <li class="sidebar-menu-item {{ menuActive('admin.hotel.room.type.*') }}">
                <a href="{{ route('admin.hotel.room.type.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Room Types')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.hotel.room.all*') }}">
                <a href="{{ route('admin.hotel.room.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Room')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.hotel.extra*') }}">
                <a href="{{ route('admin.hotel.extra-services.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Extra Services')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <!-- Manage Hotel End -->

        <!-- Manage Reservation -->
        <li class="sidebar-menu-item {{ menuActive('admin.book.room') }}">
          <a href="{{ route('admin.book.room') }}" class="nav-link">
            <i class="menu-icon las la-book-reader"></i>
            <span class="menu-title">@lang('Book Room')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive(['admin.booking.*'], 3) }}">
            <i class="menu-icon las la-book-medical"></i>
            <span class="menu-title">@lang('Manage Booking')</span>
            @if ($bookingRequestCount)
              <span class="menu-badge pill bg--danger ms-auto">
                <i class="fa fa-exclamation"></i>
              </span>
            @endif
          </a>
          <div class="sidebar-submenu {{ menuActive(['admin.booking.*'], 2) }}">
            <ul>

              <li class="sidebar-menu-item {{ menuActive('admin.booking.request.*') }}">
                <a href="{{ route('admin.booking.request.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Booking Requests')</span>
                  @if ($bookingRequestCount > 0)
                    <span class="menu-badge pill bg--danger ms-auto">
                      {{ $bookingRequestCount }}
                    </span>
                  @endif
                </a>
              </li>

              <hr class="my-1">

              <li class="sidebar-menu-item {{ menuActive('admin.booking.todays.booked*') }}">
                <a href="{{ route('admin.booking.todays.booked') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Todays Booked')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.booking.active*') }}">
                <a href="{{ route('admin.booking.active') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle text--success"></i>
                  <span class="menu-title">@lang('Active Bookings')</span>
                </a>
              </li>


              <li class="sidebar-menu-item {{ menuActive('admin.booking.checked_out*') }}">
                <a href="{{ route('admin.booking.checked_out.list') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Checked-Out Bookings')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.booking.cancelled*') }}">
                <a href="{{ route('admin.booking.cancelled.list') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Cancelled Bookings')</span>
                </a>
              </li>


              <li class="sidebar-menu-item {{ menuActive('admin.booking.all*') }}">
                <a href="{{ route('admin.booking.all') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('All Bookings')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <!-- Manage Reservation End -->

        <!-- Manage Payments -->
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.gateway*', 3) }}">
            <i class="menu-icon las la-credit-card"></i>
            <span class="menu-title">@lang('Payment Gateways')</span>

          </a>
          <div class="sidebar-submenu {{ menuActive('admin.gateway*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.gateway.automatic.index') }}">
                <a href="{{ route('admin.gateway.automatic.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Automatic Gateways')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.gateway.manual.index') }}">
                <a href="{{ route('admin.gateway.manual.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Manual Gateways')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.deposit*', 3) }}">
            <i class="menu-icon las la-file-invoice-dollar"></i>
            <span class="menu-title">@lang('Payments')</span>
            @if (0 < $pendingDepositsCount)
              <span class="menu-badge pill bg--danger ms-auto">
                <i class="fa fa-exclamation"></i>
              </span>
            @endif
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.deposit*', 2) }}">
            <ul>

              <li class="sidebar-menu-item {{ menuActive('admin.deposit.pending') }}">
                <a href="{{ route('admin.deposit.pending') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Pending Payments')</span>
                  @if ($pendingDepositsCount)
                    <span class="menu-badge pill bg--danger ms-auto">{{ $pendingDepositsCount }}</span>
                  @endif
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.deposit.approved') }}">
                <a href="{{ route('admin.deposit.approved') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Approved Payments')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.deposit.successful') }}">
                <a href="{{ route('admin.deposit.successful') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Successful Payments')</span>
                </a>
              </li>


              <li class="sidebar-menu-item {{ menuActive('admin.deposit.rejected') }}">
                <a href="{{ route('admin.deposit.rejected') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Rejected Payments')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.deposit.failed') }}">
                <a href="{{ route('admin.deposit.failed') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Failed Payments')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.deposit.list') }}">
                <a href="{{ route('admin.deposit.list') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('All Payments')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <!-- Manage Payments End -->

        <!-- Manage Reports Start -->
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.report*', 3) }}">
            <i class="menu-icon la la-list"></i>
            <span class="menu-title">@lang('Report') </span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.report*', 2) }}">
            <ul>
              <li
                class="sidebar-menu-item {{ menuActive(['admin.report.login.history', 'admin.report.login.ipHistory']) }}">
                <a href="{{ route('admin.report.login.history') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Login History')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.report.notification.history') }}">
                <a href="{{ route('admin.report.notification.history') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Notification History')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.report.booking.history') }}">
                <a href="{{ route('admin.report.booking.history') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Booking Actions')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.report.payments.received') }}">
                <a href="{{ route('admin.report.payments.received') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Received Payments')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.report.payments.returned') }}">
                <a href="{{ route('admin.report.payments.returned') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Returned Payments')</span>
                </a>
              </li>

            </ul>
          </div>
        </li>
        <!-- Manage Reports End -->

        <!-- Support Ticket Start -->
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.ticket*', 3) }}">
            <i class="menu-icon la la-ticket"></i>
            <span class="menu-title">@lang('Support Ticket') </span>
            @if (0 < $pendingTicketCount)
              <span class="menu-badge pill bg--danger ms-auto">
                <i class="fa fa-exclamation"></i>
              </span>
            @endif
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.ticket*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.ticket.pending') }}">
                <a href="{{ route('admin.ticket.pending') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Pending Ticket')</span>
                  @if ($pendingTicketCount)
                    <span class="menu-badge pill bg--danger ms-auto">{{ $pendingTicketCount }}</span>
                  @endif
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.ticket.closed') }}">
                <a href="{{ route('admin.ticket.closed') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Closed Ticket')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.ticket.answered') }}">
                <a href="{{ route('admin.ticket.answered') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Answered Ticket')</span>
                </a>
              </li>

              <li class="sidebar-menu-item {{ menuActive('admin.ticket') }}">
                <a href="{{ route('admin.ticket') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('All Ticket')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <!-- Support Ticket End -->

        <li class="sidebar-menu-item {{ menuActive('admin.subscriber.index') }}">
          <a href="{{ route('admin.subscriber.index') }}" class="nav-link"
            data-default-url="{{ route('admin.subscriber.index') }}">
            <i class="menu-icon las la-thumbs-up"></i>
            <span class="menu-title">@lang('Subscribers') </span>
          </a>
        </li>

        <!-- Home Page Settings -->
        <li class="sidebar__menu-header">@lang('Home Page Settings')</li>

        <li class="sidebar-menu-item {{ menuActive('admin.home-page.theme') }}">
          <a href="{{ route('admin.home-page.theme') }}" class="nav-link">
            <i class="menu-icon las la-home"></i>
            <span class="menu-title">@lang('Theme Choice')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.home-page.theme.version*', 3) }}">
            <i class="menu-icon las la-code-branch"></i>
            <span class="menu-title">@lang('Hero Section')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.home-page.theme.version*', 2) }}">
            <ul>
              <li class="sidebar-menu-item">
                <a href="{{ route('admin.home-page.theme.version', 'static') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Static Version')</span>
                </a>
              </li>
              <li class="sidebar-menu-item">
                <a href="{{ route('admin.home-page.theme.version', 'slider') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Slider Version')</span>
                </a>
              </li>
              <li class="sidebar-menu-item">
                <a href="{{ route('admin.home-page.theme.version', 'video') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Video Version')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.home-page.section*', 3) }}">
            <i class="menu-icon lab la-buffer"></i>
            <span class="menu-title">@lang('Manage Sections')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.home-page.section*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.intro') }}">
                <a href="{{ route('admin.home-page.section.intro') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Intro & Counter')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.room') }}">
                <a href="{{ route('admin.home-page.section.room') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Room')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.service') }}">
                <a href="{{ route('admin.home-page.section.service') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Service')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.video') }}">
                <a href="{{ route('admin.home-page.section.video') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Video')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.package') }}">
                <a href="{{ route('admin.home-page.section.package') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Package')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.facility') }}">
                <a href="{{ route('admin.home-page.section.facility') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Facilities')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.testimonial') }}">
                <a href="{{ route('admin.home-page.section.testimonial') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Testimonials')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.faq') }}">
                <a href="{{ route('admin.home-page.section.faq') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('FAQ')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.home-page.section.customize') }}">
                <a href="{{ route('admin.home-page.section.customize') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Sections Hide/Show')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.home-page.brands*') }}">
          <a href="{{ route('admin.home-page.brands.index') }}" class="nav-link">
            <i class="menu-icon lab la-bootstrap"></i>
            <span class="menu-title">@lang('Brands')</span>
          </a>
        </li>

        <!-- Home Page Settings END -->


        <!-- Frontend Manager Navigations -->
        <li class="sidebar__menu-header">@lang('Frontend Manager')</li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.frontend*', 3) }}">
            <i class="menu-icon las la-brush"></i>
            <span class="menu-title">@lang('Manage Theme')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.frontend*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.frontend.web.appearence') }}">
                <a href="{{ route('admin.frontend.web.appearence') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Website Appearence')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.frontend.preloader') }}">
                <a href="{{ route('admin.frontend.preloader') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Preloader')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.frontend.breadcrumb') }}">
                <a href="{{ route('admin.frontend.breadcrumb') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Breadcrumb')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.custom-page*') }}">
          <a href="{{ route('admin.custom-page.index') }}" class="nav-link">
            <i class="menu-icon las la-file-alt"></i>
            <span class="menu-title">@lang('Custom Pages')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.frontend.menu-settings') }}">
          <a href="{{ route('admin.frontend.menu-settings') }}" class="nav-link">
            <i class="menu-icon las la-directions"></i>
            <span class="menu-title">@lang('Menu Builder')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.popup*', 3) }}">
            <i class="menu-icon las la-images"></i>
            <span class="menu-title">@lang('Popup Notices')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.popup*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.popup.types') }}">
                <a href="{{ route('admin.popup.types') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Add Popup')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.popups.index') }}">
                <a href="{{ route('admin.popups.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Popup List')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.faqs*') }}">
          <a href="{{ route('admin.faqs.index') }}" class="nav-link">
            <i class="menu-icon las la-question-circle"></i>
            <span class="menu-title">@lang('FAQs')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.social-links*') }}">
          <a href="{{ route('admin.social-links.index') }}" class="nav-link">
            <i class="menu-icon las la-share-alt"></i>
            <span class="menu-title">@lang('Social Links')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.galler*', 3) }}">
            <i class="menu-icon las la-images"></i>
            <span class="menu-title">@lang('Gallery Management')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.galler*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.galleries.index') }}">
                <a href="{{ route('admin.galleries.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Categories')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.gallery-images.index') }}">
                <a href="{{ route('admin.gallery-images.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Images')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.blog*', 3) }}">
            <i class="menu-icon lab la-blogger"></i>
            <span class="menu-title">@lang('Blog Management')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.blog*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.blog-categories.index') }}">
                <a href="{{ route('admin.blog-categories.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Categories')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.blogs.index') }}">
                <a href="{{ route('admin.blogs.index') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Blog List')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.blogs.create') }}">
                <a href="{{ route('admin.blogs.create') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('New Blog')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.frontend.footer*', 3) }}">
            <i class="menu-icon la la-caret-square-down"></i>
            <span class="menu-title">@lang('Footer')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.frontend.footer*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.frontend.footer.info') }}">
                <a href="{{ route('admin.frontend.footer.info') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Logo & Texts')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.frontend.footer.quick-links') }}">
                <a href="{{ route('admin.frontend.footer.quick-links') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Quick Links')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!-- Frontend Manager Navigations END -->

        <!-- Settings Menu Navigations -->
        <li class="sidebar__menu-header">@lang('Settings')</li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.index') }}">
          <a href="{{ route('admin.setting.index') }}" class="nav-link">
            <i class="menu-icon las la-life-ring"></i>
            <span class="menu-title">@lang('Business Setting')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.system.configuration') }}">
          <a href="{{ route('admin.setting.system.configuration') }}" class="nav-link">
            <i class="menu-icon las la-cog"></i>
            <span class="menu-title">@lang('System Configuration')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.logo.icon') }}">
          <a href="{{ route('admin.setting.logo.icon') }}" class="nav-link">
            <i class="menu-icon las la-images"></i>
            <span class="menu-title">@lang('Logo & Favicon')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.extensions.index') }}">
          <a href="{{ route('admin.extensions.index') }}" class="nav-link">
            <i class="menu-icon las la-cogs"></i>
            <span class="menu-title">@lang('Extensions')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.currency') }}">
          <a href="{{ route('admin.setting.currency') }}" class="nav-link">
            <i class="menu-icon las la-money-bill"></i>
            <span class="menu-title">@lang('Currency')</span>
          </a>
        </li>

        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.setting.notification*', 3) }}">
            <i class="menu-icon las la-bell"></i>
            <span class="menu-title">@lang('Notification Setting')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.setting.notification*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.global') }}">
                <a href="{{ route('admin.setting.notification.global') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Global Template')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.email') }}">
                <a href="{{ route('admin.setting.notification.email') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Email Setting')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.sms') }}">
                <a href="{{ route('admin.setting.notification.sms') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('SMS Setting')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.templates') }}">
                <a href="{{ route('admin.setting.notification.templates') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Notification Templates')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.seo') }}">
          <a href="{{ route('admin.setting.seo') }}" class="nav-link">
            <i class="menu-icon las la-globe"></i>
            <span class="menu-title">@lang('SEO Manager')</span>
          </a>
        </li>

        <li class="sidebar-menu-item {{ menuActive('admin.setting.languages.index') }}">
          <a href="{{ route('admin.setting.languages.index') }}" class="nav-link">
            <i class="menu-icon las la-language"></i>
            <span class="menu-title">@lang('Languages')</span>
          </a>
        </li>
        <!-- Settings Menu Navigations End -->

        <li class="sidebar__menu-header">@lang('Extra')</li>

        <li class="sidebar-menu-item {{ menuActive('admin.system.maintenance.mode') }}">
          <a href="{{ route('admin.system.maintenance.mode') }}" class="nav-link">
            <i class="menu-icon las la-robot"></i>
            <span class="menu-title">@lang('Maintenance Mode')</span>
          </a>
        </li>


        <li class="sidebar-menu-item {{ menuActive('admin.system.cookie') }}">
          <a href="{{ route('admin.system.cookie') }}" class="nav-link">
            <i class="menu-icon las la-cookie-bite"></i>
            <span class="menu-title">@lang('GDPR Cookie')</span>
          </a>
        </li>


        <li class="sidebar-menu-item sidebar-dropdown">
          <a href="javascript:void(0)" class="{{ menuActive('admin.system*', 3) }}">
            <i class="menu-icon la la-server"></i>
            <span class="menu-title">@lang('System')</span>
          </a>
          <div class="sidebar-submenu {{ menuActive('admin.system*', 2) }}">
            <ul>
              <li class="sidebar-menu-item {{ menuActive('admin.system.server.info') }}">
                <a href="{{ route('admin.system.server.info') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Server')</span>
                </a>
              </li>
              <li class="sidebar-menu-item {{ menuActive('admin.system.optimize') }}">
                <a href="{{ route('admin.system.optimize') }}" class="nav-link">
                  <i class="menu-icon las la-dot-circle"></i>
                  <span class="menu-title">@lang('Cache')</span>
                </a>
              </li>
            </ul>
          </div>
        </li>


        <li class="sidebar-menu-item {{ menuActive('admin.system.custom.css') }}">
          <a href="{{ route('admin.system.custom.css') }}" class="nav-link">
            <i class="menu-icon lab la-css3-alt"></i>
            <span class="menu-title">@lang('Custom CSS')</span>
          </a>
        </li>

      </ul>
      <div class="text-uppercase mb-3 text-center">
        <span class="text-light">NEXT HOTEL</span>
      </div>
    </div>
  </div>
</div>
<!-- sidebar end -->

@push('script')
  <script>
    let sidebarActive = $('#sidebar__menuWrapper').find(".active");
    if (sidebarActive.length > 0) {
      $('#sidebar__menuWrapper').animate({
        scrollTop: parseInt(sidebarActive.offset().top - 320)
      }, 500);
    }
  </script>
@endpush
