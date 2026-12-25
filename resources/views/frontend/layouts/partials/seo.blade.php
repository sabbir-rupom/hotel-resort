@php
  $socialImageSize = explode('x', getFileSize('seo'));
  $socialImage = getImage(getFilePath('seo') . '/' . getSetting('seo_image'));
  $socialImageExt = pathinfo(parse_url($socialImage, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'png';
  $siteName = $general->site_name ?? 'Hotel Booking Manager';
@endphp

@hasSection('meta-data')
  @yield('meta-data')
@else
  <meta name="title" content="{{ $siteName }}">
  <meta name="description" content="{{ $general->seo_description ?? '' }}">
  <meta name="keywords" content="{{ implode(',', is_array($general->seo_keywords ?? null) ? $general->seo_keywords : []) }}">
@endif

{{-- <!-- Apple Stuff --> --}}
@hasSection('apple-meta-data')
  @yield('apple-meta-data')
@else
  <link rel="apple-touch-icon" href="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black">
  <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
@endif

{{-- <!-- Google / Search Engine Tags --> --}}
@hasSection('google-meta-data')
  @yield('google-meta-data')
@else
  <meta itemprop="name" content="{{ $siteName }}">
  <meta itemprop="description" content="{{ $general->seo_social_description ?? ($general->seo_description ?? '') }}">
  <meta itemprop="image" content="{{ $socialImage }}">
@endif

{{-- <!-- Facebook Meta Tags --> --}}
@hasSection('facebook-meta-data')
  @yield('facebook-meta-data')
@else
  <meta property="og:type" content="website">
  <meta property="og:title" content="{{ $general->seo_social_title ?? $siteName }}">
  <meta property="og:description" content="{{ $general->seo_social_description ?? ($general->seo_description ?? '') }}">
  <meta property="og:image" content="{{ $socialImage }}" />
  <meta property="og:image:type" content="image/{{ $socialImageExt }}" />
  <meta property="og:image:width" content="{{ $socialImageSize[0] ?? 1180 }}" />
  <meta property="og:image:height" content="{{ $socialImageSize[1] ?? 600 }}" />
  <meta property="og:url" content="{{ url()->current() }}">
@endif

{{-- <!-- Twitter Meta Tags --> --}}
@hasSection('twitter-meta-data')
  @yield('twitter-meta-data')
@else
  <meta name="twitter:card" content="summary_large_image">
@endif
