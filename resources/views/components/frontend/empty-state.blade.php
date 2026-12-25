@props([
    'icon' => 'fas fa-inbox',
    'title' => 'No Data Found',
    'message' => null,
    'actionText' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'empty-rooms-card text-center']) }}>
  <div class="empty-rooms-icon" aria-hidden="true">
    <i class="{{ $icon }}"></i>
  </div>
  <h3>{{ $title }}</h3>
  @if ($message)
    <p>{{ $message }}</p>
  @endif
  @if ($actionText && $actionUrl)
    <a href="{{ $actionUrl }}" class="btn btn-primary btn-filled mt-3">
      <span>{{ $actionText }}</span>
      <i class="fas fa-redo"></i>
    </a>
  @endif
</div>
