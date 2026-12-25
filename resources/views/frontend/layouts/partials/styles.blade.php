<link href="{{ url('build/assets/css/fonts-all.min.css') }}" rel="stylesheet">
<link href="{{ url('build/assets/vendor/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ url('build/assets/css/iziToast.min.css') }}" />
<link href="{{ url('build/assets/vendor/magnific-popup/magnific-popup.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('build/assets/css/cookie.css') }}" />

@stack('css-vendor')

@vite('resources/frontend/sass/styles.scss')

@if (is_file(public_path('uploads/custom.css')))
  <link rel="stylesheet" href="{{ asset('uploads/custom.css') }}?v={{ filemtime(public_path('uploads/custom.css')) }}" />
@endif

@stack('css')

@php
  $colorBase = preg_replace('/[^0-9a-fA-F]/', '', (string) getSetting('color_base', '2E6F5E')) ?: '2E6F5E';
  $colorSecondary = preg_replace('/[^0-9a-fA-F]/', '', (string) getSetting('color_secondary', '222222')) ?: '222222';
  $colorBreadcrumb = preg_replace('/[^0-9a-fA-F]/', '', (string) getSetting('color_breadcrumb_overlay', 'FDE5E6')) ?: 'FDE5E6';
  $colorBreadcrumbOpacity = (float) getSetting('color_breadcrumb_overlay_opacity', 0.75);
  $colorLight = preg_replace('/[^0-9a-fA-F]/', '', (string) getSetting('color_light', 'f1f8ff')) ?: 'f1f8ff';
@endphp

<style>
  :root {
    --base-color: #{{ $colorBase }};
    --bs-primary: #{{ $colorBase }};
    --bs-secondary: #{{ $colorSecondary }};
    --bs-primary-rgb: {{ hex2rgb('#' . $colorBase) }};
    --bs-secondary-rgb: {{ hex2rgb('#' . $colorSecondary) }};
    --breadcrumb-overlay: #{{ $colorBreadcrumb }};
    --breadcrumb-overlay-opacity: {{ $colorBreadcrumbOpacity }};
    --bs-light: #aeb7ca;
    --bs-light-rgb: 174, 183, 202;
    --color-light: #{{ $colorLight }};

    /* Background image url issue fix variables  */
    --img-pagination-arrow-prev: url({{ Vite::asset('resources/images/slider/img1.png') }});
    --img-pagination-arrow-next: url({{ Vite::asset('resources/images/slider/img2.png') }});
    --img-feedback-section: url({{ Vite::asset('resources/images/shape/05.png') }});
    --img-feedback-client: url({{ Vite::asset('resources/images/shape/10.png') }});
    --img-intro-section: url({{ Vite::asset('resources/images/shape/13.png') }});
    --img-blog-section: url({{ Vite::asset('resources/images/shape/09.png') }});
  }

  .btn-primary {
    --bs-btn-bg: #{{ $colorBase }};
    --bs-btn-border-color: #{{ $colorBase }};
    --bs-btn-hover-bg: #{{ $colorBase }};
    --bs-btn-hover-border-color: #{{ $colorBase }};
    --bs-btn-active-bg: #{{ $colorBase }};
    --bs-btn-active-border-color: #{{ $colorBase }};
    --bs-btn-disabled-bg: #{{ $colorBase }};
    --bs-btn-disabled-border-color: #{{ $colorBase }};
  }

  .btn-secondary {
    --bs-btn-bg: var(--bs-secondary);
    --bs-btn-border-color: var(--bs-secondary);
    --bs-btn-hover-color: #fff;
    --bs-btn-focus-shadow-rgb: 130, 138, 145;
    --bs-btn-active-color: #fff;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: var(--bs-secondary);
    --bs-btn-disabled-border-color: var(--bs-secondary);
  }

  .breadcrumb-area::after {
    background: linear-gradient(
      135deg,
      rgba(11, 17, 32, 0.84) 0%,
      rgba(15, 23, 42, 0.72) 55%,
      rgba(var(--bs-primary-rgb), 0.38) 100%
    );
  }
</style>
