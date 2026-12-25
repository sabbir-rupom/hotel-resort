<div class="row align-items-center mb-30 justify-content-between">
  <div class="col-lg-4 col-sm-6">
    <h6 class="page-title">{{ __($pageTitle) }}</h6>
  </div>

  @hasSection('breadcrumb-plugins')
    <div class="col-lg-8 col-sm-6 text-sm-end mt-sm-0 mt-3 right-part">
      @yield('breadcrumb-plugins')
    </div>
  @endif
</div>
