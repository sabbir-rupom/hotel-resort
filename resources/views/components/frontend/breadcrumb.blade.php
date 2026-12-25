@props([
    'breadTitle' => 'Breadcrumb Title',
    'item0' => 'Home',
    'item0_url' => url('/'),
    'item1' => null,
    'item1_url' => null,
    'item2' => null,
])

@php
  $decode = fn ($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES, 'UTF-8') : $v;
  $breadTitle = $decode($breadTitle);
  $item0 = $decode($item0);
  $item1 = $decode($item1);
  $item2 = $decode($item2);

  $breadcrumbRel = 'uploads/breadcrumb.png';
  $breadcrumbAbs = public_path($breadcrumbRel);
  $breadcrumbUrl = is_file($breadcrumbAbs)
      ? asset($breadcrumbRel) . '?v=' . filemtime($breadcrumbAbs)
      : (!empty($home->theme_version_static_image) ? getImage($home->theme_version_static_image) : null);
@endphp

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-area d-flex align-items-center position-relative bg-img-center"
  @if ($breadcrumbUrl) style="background-image: url('{{ $breadcrumbUrl }}');" @endif>
  <div class="container a-container">
    <div class="breadcrumb-content text-center">
      <h1>{{ $breadTitle }}</h1>

      <nav aria-label="breadcrumb">
        <ul class="breadcrumb-trail list-inline">
          <li>
            <a href="{{ $item0_url }}">
              <i class="fas fa-home me-1"></i>{{ $item0 }}
            </a>
          </li>

          @if ($item1)
            <li class="sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
            @if ($item1_url)
              <li><a href="{{ $item1_url }}">{{ $item1 }}</a></li>
            @else
              <li class="current" aria-current="page">{{ $item1 }}</li>
            @endif
          @endif

          @if ($item2)
            <li class="sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
            <li class="current" aria-current="page">{{ $item2 }}</li>
          @endif
        </ul>
      </nav>
    </div>
  </div>
</section>
<!-- Breadcrumb Section End -->
