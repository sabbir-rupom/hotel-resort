<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>
    @hasSection('title')
      @yield('title')
    @else
      @lang($general->site_name ?? 'Hotel Booking Manager')
    @endif
  </title>

  <!-- Google Fonts preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- App favicon -->
  <link rel="shortcut icon" href="{{ getImage(getFilePath('logoIcon') . '/favicon.png') }}">

  @includeIf('frontend.layouts.partials.seo')

  @include('frontend.layouts.partials.styles')
</head>

<body id="top" class="theme-one">
  @includeIf('frontend.layouts.partials.body-top')

  @if (isTrue($general->preloader_status ?? false))
    <div class="loader" id="preLoader">
      <img class="lazy" data-src="{{ getImage(getSetting('preloader_image')) }}" alt="">
    </div>
  @endif

  <header>
    @include('frontend.layouts.partials.header-topbar')
    @include('frontend.layouts.partials.header-navbar')
  </header>

  @hasSection('breadcrumb')
    @yield('breadcrumb')
  @endif
  <main>
    @yield('content')
  </main>

  @if (($home->section_enable_top_footer ?? false) || ($home->section_enable_copyright ?? false))
    <footer>
      <div class="container">
        @if ($home->section_enable_top_footer ?? false)
          @includeIf('frontend.layouts.partials.footer-top')
        @endif

        @if ($home->section_enable_copyright ?? false)
          @include('frontend.layouts.partials.footer-bottom')
        @endif
      </div>
    </footer>
  @endif

  {{-- Notification Toast start --}}
  @include('partials.notify')
  {{-- Notification Toast end --}}

  {{-- Popups start --}}
  @includeIf('frontend.layouts.partials.popups')
  {{-- Popups end --}}

  @include('frontend.layouts.partials.scripts')

  @includeIf('frontend.layouts.partials.body-bottom')
</body>

</html>
