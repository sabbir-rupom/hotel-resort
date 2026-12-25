@props([
    'type' => 'basic',
    'value' => 0,
    'min' => 0,
    'max' => 100,
    'minValue' => 0,
    'maxValue' => 100,
    'step' => 1,
    'name' => 'input_range',
    'target' => '',
    'class' => '',
    'id' => '',
])

<div class="nxt-range-slider">
  @if ($type == 'double')

    <div class="double-range-slider {{ $class }}"
      @if ($target) data-target="{{ $target }}" @endif
      @if ($id) id="{{ $id }}" @endif data-foreground="#{!! getSetting('color_base', '2E6F5E') !!}"
      data-background="#e2e8f0">
      @if (empty($target))
        <label class="range-view">
          Min: <span class="min pe-2">{{ $min }}</span>
          Max: <span class="max">{{ $max }}</span>
        </label>
      @endif
      <div class="position-relative mt-3">
        <div class="range-slider-track"></div>
        <input type="range" min="{{ $min }}" max={{ $max }} value="{{ $minValue }}"
          class="input-range" name="min_range" />
        <input type="range" min="{{ $min }}" max={{ $max }} value="{{ $maxValue }}"
          class="input-range" name="max_range" />
      </div>
    </div>
  @else
    <div class="basic-range {{ $class }}" @if ($id) id="{{ $id }}" @endif>
      <label>
        Input:
        <span class="input-counter">{{ $value }}</span>
      </label>
      <input type="range" class="form-range" min="{{ $min }}" max="{{ $max }}"
        step="{{ $step }}" value="{{ $value }}"
        @if ($name) name="{{ $name }}" @endif />
    </div>
  @endif

</div>
