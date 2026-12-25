@extends('admin.layouts.app')

@section('panel')
  <div class="card">
    <div class="card-body">

      @include('admin.frontend.menu-settings.partials.menu-edit-selection')

      @if (isset($currentMenu) && !empty($currentMenu))
        <div class="row">
          <div class="col-lg-5">
            <div class="card-title mb-3">
              Add menu items
            </div>

            <div class="sticky-div-menu mb-4">
              <div>
                <div class="accordion" id="accordionMenuSetup">
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="menu--pageLink">
                      <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#menu--pageForm" aria-expanded="true" aria-controls="menu--pageForm">
                        Pages
                      </button>
                    </h2>
                    <div id="menu--pageForm" class="accordion-collapse collapse show" aria-labelledby="menu--pageLink"
                      data-bs-parent="#accordionMenuSetup" style="">
                      <div class="accordion-body">
                        @include('admin.frontend.menu-settings.partials.form-page-link')
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="menu--customLink">
                      <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#menu--customForm" aria-expanded="false" aria-controls="menu--customForm">
                        Custom Link
                      </button>
                    </h2>
                    <div id="menu--customForm" class="accordion-collapse collapse" aria-labelledby="menu--customLink"
                      data-bs-parent="#accordionMenuSetup">
                      <div class="accordion-body">
                        @include('admin.frontend.menu-settings.partials.form-custom-link')
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <div class="col-lg-7">
            <div class="card-title mb-3">Menu structure</div>

            <div class="border">
              <form action="{{ route('admin.frontend.menu-settings.save') }}" method="post" class="bg-light px-3 py-2">
                @csrf
                <div class="row">
                  <label class="col-auto col-form-label text-dark">Menu Name</label>
                  <div class="col">
                    <input class="form-control" disabled value="{{ $currentMenu->name }}" />
                  </div>
                </div>
                <input type="hidden" name="items" value="">
                <input type="hidden" name="menu_id" value="{{ $currentMenu->id }}">
              </form>
              @include('admin.frontend.menu-settings.partials.form-sortable')
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection

@push('script')
  <script src="{{ asset('build/assets/js/sortable.min.js') }}"></script>
  @vite(['resources/admin/js/menu-dnd-form.js'])
@endpush
