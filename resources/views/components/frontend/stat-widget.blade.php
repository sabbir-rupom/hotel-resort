@props([
    'title',
    'amount',
    'icon' => 'las la-clipboard-list',
    'variant' => 'base',
])

<div class="col-xxl-4 col-sm-6 col-lg-4">
  <div {{ $attributes->merge(['class' => "widget widget--{$variant}"]) }}>
    <div class="widget__header">
      <div class="widget__icon">
        <i class="{{ $icon }}"></i>
      </div>
    </div>
    <div class="widget__body">
      <h6 class="widget__title">{{ $title }}</h6>
      <h3 class="widget__amount">{{ $amount }}</h3>
    </div>
  </div>
</div>
