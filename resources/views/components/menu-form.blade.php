@props([
    'submenu' => false,
    'class' => 'item-depth-0',
])

@php
  $menuUrl = isset($menuUrl) ? trim($menuUrl) : url('/');
  $menuText = isset($menuText) ? trim($menuText) : 'Home';
  $menuTarget = isset($menuTarget) ? trim($menuTarget) : 'self';
  $submenu = isset($isChild) ? true : false;
  $page = isset($page) ? true : false;
@endphp

<div class="item {{ $class }}">
  <div class="row">

    <div class="col-md-6 col-sm-12 menu-label px-3 py-2">{!! $menuText !!}</div>
    <div class="col-md-6 col-sm-12 text-start text-md-end">
        <div class="btn-group h-100" role="group" aria-label="Basic example">
          <button type="button" class="btn btn--primary item-action btnUp">
            <i class="fas fa-angle-up"></i>
          </button>
          <button type="button" class="btn btn--primary item-action btnDown">
            <i class="fas fa-angle-down"></i>
          </button>
          <button type="button" class="btn btn--primary item-action btnLeft">
            <i class="fas fa-arrow-left"></i>
          </button>
          <button type="button" class="btn btn--primary item-action btnRight">
            <i class="fas fa-arrow-right"></i>
          </button>
          <button type="button" class="btn btn-sm btn-secondary item-toggle">
            <i class="ps-1 fas fa-edit"></i>
          </button>
        </div>
    </div>
  </div>
  <div class="toggle d-none">
    <input type="text" class="form-control mb-3 menu-text" value="{!! $menuText !!}"
      placeholder="Menu Label" />
    @if ($page)
      <input type="hidden" class="menu-url" value="{{ $menuUrl }}" />
    @else
      <input type="text" class="form-control mb-3 menu-url" value="{{ $menuUrl }}"
        placeholder="Page Route / Full Link" />
    @endif
    <select class="form-control form-select menu-target mb-3">
      <option value="self" {{ $menuTarget === 'self' ? 'selected' : '' }}>Self</option>
      <option value="blank" {{ $menuTarget === 'blank' ? 'selected' : '' }}>Blank</option>
      <option value="top" {{ $menuTarget === 'top' ? 'selected' : '' }}>Top</option>
    </select>
    <div class="menu-action">
      <a class="text-danger me-2" data-action="delete">Remove</a>
      <a class="text-primary" data-action="cancel">Cancel</a>
    </div>
  </div>
</div>
