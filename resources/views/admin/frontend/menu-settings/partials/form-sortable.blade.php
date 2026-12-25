<div class="p-3">
  <div class="nxt-sortable" id="sortable--menu" data-itemClass="item-depth-0">
    @if (count($menu) > 0)
      @foreach ($menu as $i => $v)
        {{-- LOOP 1 START --}}
        <x-menu-form class="item-depth-0">
          <x-slot name="menuUrl">{!! $v['url'] !!}</x-slot>
          <x-slot name="menuText">{!! $v['text'] !!}</x-slot>
          <x-slot name="menuTarget">{!! $v['target'] !!}</x-slot>
        </x-menu-form>

        @if ($v['submenu'] && count($v['submenu']) > 0)
          @foreach ($v['submenu'] as $x)
            {{-- LOOP 2 START --}}
            <x-menu-form class="item-depth-1">
              <x-slot name="menuUrl">{!! $x['url'] !!}</x-slot>
              <x-slot name="menuText">{!! $x['text'] !!}</x-slot>
              <x-slot name="menuTarget">{!! $x['target'] !!}</x-slot>
              <x-slot name="isChild">1</x-slot>
            </x-menu-form>

            @if ($x['submenu'] && count($x['submenu']) > 0)
              @foreach ($x['submenu'] as $y)
                <x-menu-form class="item-depth-2">
                  <x-slot name="menuUrl">{!! $y['url'] !!}</x-slot>
                  <x-slot name="menuText">{!! $y['text'] !!}</x-slot>
                  <x-slot name="menuTarget">{!! $y['target'] !!}</x-slot>
                  <x-slot name="isChild">2</x-slot>
                </x-menu-form>
              @endforeach
            @endif

            {{-- LOOP 2 END --}}
          @endforeach
        @endif

        {{-- LOOP 1 END --}}
      @endforeach
    @endif
  </div>

  <div class="d-flex justify-content-between mt-3">
    <button type="button" id="btn--saveMenu"
      class="btn btn--primary w-100 py-3 px-5 fs-5 mt-4">@lang('Save Menu')</button>
  </div>
</div>

<div class="d-none">
  <div class="template-menuCustom">
    <x-menu-form class="item-depth-0" />
  </div>
  <div class="template-menuPage">
    <x-menu-form class="item-depth-0">
      <x-slot name="page">1</x-slot>
    </x-menu-form>
  </div>
</div>
